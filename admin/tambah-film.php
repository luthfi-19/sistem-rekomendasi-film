<?php
require_once '../config/database.php';

// Cek apakah tombol simpan ditekan
if (isset($_POST['simpan'])) {
    // KITA TAMBAHKAN mysqli_real_escape_string UNTUK MENGAMANKAN TEKS
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $year  = mysqli_real_escape_string($conn, $_POST['year']);
    $desc  = mysqli_real_escape_string($conn, $_POST['description']);

    // Logic Upload Gambar (Tetap sama, tidak berubah)
    $posterName = $_FILES['poster']['name'];

    // Logic Upload Gambar
    $posterName = $_FILES['poster']['name'];
    $posterTmp  = $_FILES['poster']['tmp_name'];
    $uploadDir  = '../uploads/poster/';
    
    // Pastikan folder uploads ada, buat nama file unik agar tidak bentrok
    $posterNewName = time() . '_' . $posterName;
    
    // Pindahkan file dari sementara ke folder tujuan
    if (move_uploaded_file($posterTmp, $uploadDir . $posterNewName)) {
        // Jika upload berhasil, masukkan data ke database
        $query = "INSERT INTO films (title, genre, release_year, description, poster) 
                  VALUES ('$title', '$genre', '$year', '$desc', '$posterNewName')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Film berhasil ditambahkan!'); window.location='film.php';</script>";
        } else {
            echo "Error Database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal upload gambar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans antialiased">

    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-3xl font-bold mb-6 text-red-600">Tambah Film Baru</h1>
        
        <form action="" method="POST" enctype="multipart/form-data" class="bg-gray-800 p-6 rounded-lg shadow-lg">
            
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Judul Film</label>
                <input type="text" name="title" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-300 mb-2">Genre</label>
                    <select name="genre" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500">
                        <option value="Action">Action</option>
                        <option value="Drama">Drama</option>
                        <option value="Comedy">Comedy</option>
                        <option value="Horror">Horror</option>
                        <option value="Sci-Fi">Sci-Fi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 mb-2">Tahun Rilis</label>
                    <input type="number" name="year" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Sinopsis / Deskripsi</label>
                <textarea name="description" rows="3" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500"></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 mb-2">Poster Film</label>
                <input type="file" name="poster" accept="image/*" required class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-600 file:text-white hover:file:bg-red-700">
            </div>

            <button type="submit" name="simpan" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition">
                Simpan Film
            </button>
            
            <div class="mt-4 text-center">
                <a href="film.php" class="text-gray-400 hover:text-white">Kembali ke Daftar Film</a>
            </div>
        </form>
    </div>

</body>
</html>