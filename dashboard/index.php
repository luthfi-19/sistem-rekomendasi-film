<?php
session_start();
require_once '../config/database.php';

// 1. Cek Login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// 2. Logic Simpan Genre
if (isset($_POST['simpan_genre'])) {
    $genres = $_POST['genres'];
    mysqli_query($conn, "DELETE FROM user_genres WHERE user_id = '$user_id'");
    foreach ($genres as $genre) {
        $query = "INSERT INTO user_genres (user_id, genre) VALUES ('$user_id', '$genre')";
        mysqli_query($conn, $query);
    }
    header("Location: index.php"); 
    exit;
}

// 3. Cek Preferensi Genre User
$cekGenre = mysqli_query($conn, "SELECT genre FROM user_genres WHERE user_id = '$user_id'");
$userGenres = [];
while($row = mysqli_fetch_assoc($cekGenre)) {
    $userGenres[] = $row['genre'];
}
$isNewUser = (count($userGenres) == 0);

// ==========================================
// 🧠 LOGIC BARU: QUERY DENGAN RATING AVG
// ==========================================

// Fungsi bantu untuk membuat Query (Biar kode rapi)
// Mengambil data film + Rata-rata Ratingnya
function getFilmsQuery($conn, $condition = "") {
    // SELECT films.*, AVG(ratings.rating) ...
    // COALESCE(..., 0) artinya jika belum ada rating, anggap nilainya 0
    return "SELECT films.*, COALESCE(AVG(ratings.rating), 0) as avg_rating 
            FROM films 
            LEFT JOIN ratings ON films.id = ratings.film_id 
            $condition 
            GROUP BY films.id 
            ORDER BY avg_rating DESC, films.id DESC";
}

// A. Query Rekomendasi (Filter Genre + Sort Rating Tertinggi)
$rekomendasiFilms = false; // Default kosong
if (!$isNewUser) {
    // Siapkan list genre untuk SQL: 'Action','Horror'
    $genreList = "'" . implode("','", $userGenres) . "'"; 
    
    // Panggil fungsi query dengan filter genre
    $sqlRec = getFilmsQuery($conn, "WHERE films.genre IN ($genreList)");
    // Batasi cuma 5 film terbaik
    $sqlRec .= " LIMIT 5"; 
    
    $rekomendasiFilms = mysqli_query($conn, $sqlRec);
}

// B. Query Semua Film (Tetap urut rating tertinggi buat Explore)
$sqlAll = getFilmsQuery($conn);
$resultAll = mysqli_query($conn, $sqlAll);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Film Recs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans antialiased pb-20">

    <nav class="flex justify-between items-center p-6 bg-gray-800 shadow-md sticky top-0 z-50">
        <div class="text-2xl font-bold text-red-600 tracking-wider">NETFLIX <span class="text-white text-sm font-normal">KW</span></div>
        <div class="flex items-center gap-4">
            <span class="hidden md:inline">Halo, <span class="font-bold text-red-500"><?= $user_name; ?></span></span>
            <a href="../logout.php" class="bg-red-600 px-4 py-2 rounded text-sm hover:bg-red-700 transition">Logout</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 mt-8">

        <?php if ($isNewUser): ?>
            <div class="bg-gray-800 p-8 rounded-lg text-center max-w-2xl mx-auto mt-10 shadow-2xl border border-gray-700">
                <h2 class="text-3xl font-bold mb-4">Satu langkah lagi! 🎬</h2>
                <p class="text-gray-400 mb-6">Pilih genre favoritmu agar kami tidak salah memberi rekomendasi.</p>
                
                <form action="" method="POST">
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-left mb-8">
                        <?php 
                        $listGenre = ['Action', 'Drama', 'Comedy', 'Horror', 'Sci-Fi'];
                        foreach($listGenre as $g): 
                        ?>
                        <label class="flex items-center space-x-3 cursor-pointer bg-gray-700 p-3 rounded hover:bg-gray-600 transition">
                            <input type="checkbox" name="genres[]" value="<?= $g; ?>" class="w-5 h-5 accent-red-600 rounded">
                            <span><?= $g; ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" name="simpan_genre" class="bg-red-600 text-white px-8 py-3 rounded-full font-bold hover:bg-red-700 w-full md:w-auto shadow-lg hover:shadow-red-500/50 transition">
                        Mulai Menonton 🚀
                    </button>
                </form>
            </div>

        <?php else: ?>
            
            <div class="mb-12">
                <div class="flex items-center mb-6 border-l-4 border-red-600 pl-4">
                    <div>
                        <h2 class="text-2xl font-bold">Pilihan Terbaik Untukmu 🔥</h2>
                        <p class="text-gray-400 text-sm mt-1">Genre favorit: <span class="text-gray-300"><?= implode(", ", $userGenres); ?></span></p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    <?php if(mysqli_num_rows($rekomendasiFilms) > 0): ?>
                        <?php while($film = mysqli_fetch_assoc($rekomendasiFilms)): ?>
                            <?php include 'card_film.php'; ?> 
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="col-span-full text-gray-500 italic py-4">Belum ada film dengan rating tinggi di genre ini.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold mb-6 border-l-4 border-gray-600 pl-4">Semua Koleksi Film 🎬</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    <?php while($film = mysqli_fetch_assoc($resultAll)): ?>
                        <?php include 'card_film.php'; ?>
                    <?php endwhile; ?>
                </div>
            </div>

        <?php endif; ?>

    </div>

</body>
</html>