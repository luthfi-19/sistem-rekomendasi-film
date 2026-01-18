<?php
session_start();
require_once '../config/database.php';

// 1. Cek Login & Cek ID Film
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['film_id'])) {
    header("Location: index.php"); // Jika tidak ada ID film di URL, tendang ke dashboard
    exit;
}

$user_id = $_SESSION['user_id'];
$film_id = $_GET['film_id'];

// 2. Ambil Data Film untuk ditampilkan
$queryFilm = "SELECT * FROM films WHERE id = '$film_id'";
$resultFilm = mysqli_query($conn, $queryFilm);
$film = mysqli_fetch_assoc($resultFilm);

if (!$film) {
    echo "Film tidak ditemukan!";
    exit;
}

// 3. Cek Rating Lama (Apakah user ini sudah pernah menilai film ini?)
$queryRating = "SELECT * FROM ratings WHERE user_id = '$user_id' AND film_id = '$film_id'";
$resultRating = mysqli_query($conn, $queryRating);
$existingRating = mysqli_fetch_assoc($resultRating);

// Logic Default: Kalau belum ada rating, nilai default kosong
$bintang_lama = "";
$review_lama  = "";
$tombol_text  = "Kirim Rating";

if ($existingRating) {
    $bintang_lama = $existingRating['rating'];
    $review_lama  = $existingRating['review'];
    $tombol_text  = "Update Rating"; // Ubah teks tombol jika update
}

// 4. PROSES FORM SUBMIT
if (isset($_POST['kirim_rating'])) {
    $rating_input = $_POST['rating'];
    // Penting: Sanitasi input text review (Pelajaran dari error sebelumnya!)
    $review_input = mysqli_real_escape_string($conn, $_POST['review']);

    if ($existingRating) {
        // SKENARIO A: UPDATE (Jika sudah pernah rating)
        $query = "UPDATE ratings 
                  SET rating = '$rating_input', review = '$review_input' 
                  WHERE user_id = '$user_id' AND film_id = '$film_id'";
    } else {
        // SKENARIO B: INSERT (Jika belum pernah rating)
        $query = "INSERT INTO ratings (user_id, film_id, rating, review) 
                  VALUES ('$user_id', '$film_id', '$rating_input', '$review_input')";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Terima kasih! Rating berhasil disimpan.'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beri Rating - <?= $film['title']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans antialiased flex items-center justify-center min-h-screen p-4">

    <div class="bg-gray-800 rounded-lg shadow-2xl max-w-4xl w-full overflow-hidden flex flex-col md:flex-row">
        
        <div class="md:w-1/3 relative">
            <img src="../uploads/poster/<?= $film['poster']; ?>" class="w-full h-full object-cover opacity-80">
            <div class="absolute bottom-0 left-0 p-4 bg-gradient-to-t from-gray-900 to-transparent w-full">
                <h2 class="text-2xl font-bold text-white"><?= $film['title']; ?></h2>
                <p class="text-gray-300 text-sm"><?= $film['release_year']; ?> • <?= $film['genre']; ?></p>
            </div>
        </div>

        <div class="md:w-2/3 p-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Beri Penilaian</h1>
                    <p class="text-gray-400 text-sm"><?= $film['description']; ?></p>
                </div>
                <a href="index.php" class="text-gray-500 hover:text-white text-2xl">&times;</a>
            </div>

            <form action="" method="POST">
                
                <div class="mb-6">
                    <label class="block text-gray-300 mb-2 font-bold">Rating Kamu (1-10)</label>
                    <div class="flex space-x-2 overflow-x-auto pb-2">
                        <?php for($i=1; $i<=10; $i++): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="<?= $i; ?>" class="hidden peer" required 
                                <?= ($bintang_lama == $i) ? 'checked' : ''; ?>>
                                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-700 peer-checked:bg-yellow-500 peer-checked:text-black hover:bg-gray-600 transition font-bold">
                                    <?= $i; ?>
                                </div>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-300 mb-2 font-bold">Review Singkat</label>
                    <textarea name="review" rows="4" placeholder="Bagaimana pendapatmu tentang film ini?" class="w-full p-3 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500 text-white"><?= $review_lama; ?></textarea>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" name="kirim_rating" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded transition w-full md:w-auto">
                        <?= $tombol_text; ?>
                    </button>
                    <?php if($existingRating): ?>
                        <span class="text-sm text-green-400">✓ Kamu sudah menilai film ini sebelumnya</span>
                    <?php endif; ?>
                </div>

            </form>
        </div>
    </div>

</body>
</html>