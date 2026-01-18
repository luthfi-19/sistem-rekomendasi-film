<?php
require_once '../config/database.php';

// Logic Hapus Film
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Hapus data dari database
    $queryHapus = "DELETE FROM films WHERE id = '$id'";
    mysqli_query($conn, $queryHapus);
    echo "<script>alert('Data dihapus!'); window.location='film.php';</script>";
}

// Ambil data film dari database (Terbaru di atas)
$query = "SELECT * FROM films ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Film - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans antialiased">

    <nav class="bg-gray-800 p-4 mb-8 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-red-600 font-bold text-xl">ADMIN PANEL</div>
            <div class="flex gap-4">
                <a href="../index.php" target="_blank" class="text-gray-300 hover:text-white py-2">Lihat Website</a>
                <a href="../logout.php" class="bg-gray-700 hover:bg-red-600 text-white px-4 py-2 rounded transition">Logout</a>
            </div>
        </div>
    </nav>

        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-white">Kelola Data Film</h1>
                <a href="tambah-film.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded flex items-center gap-2">
                <span>+</span> Tambah Film Baru
                </a>
            </div>

        <div class="overflow-x-auto bg-gray-800 rounded-lg shadow-lg">
            <table class="min-w-full text-left">
                <thead class="bg-gray-700 text-gray-300 border-b border-gray-600">
                    <tr>
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Poster</th>
                        <th class="py-3 px-4">Judul</th>
                        <th class="py-3 px-4">Genre</th>
                        <th class="py-3 px-4">Tahun</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300">
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="border-b border-gray-700 hover:bg-gray-750">
                            <td class="py-3 px-4"><?= $no++; ?></td>
                            <td class="py-3 px-4">
                                <img src="../uploads/poster/<?= $row['poster']; ?>" alt="Poster" class="w-12 h-16 object-cover rounded">
                            </td>
                            <td class="py-3 px-4 font-bold text-white"><?= $row['title']; ?></td>
                            <td class="py-3 px-4"><?= $row['genre']; ?></td>
                            <td class="py-3 px-4"><?= $row['release_year']; ?></td>
                            <td class="py-3 px-4 text-center">
                                <a href="?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus film ini?')" class="text-red-500 hover:text-red-400">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-500">Belum ada data film.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>