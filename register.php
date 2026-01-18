<?php
require_once 'config/database.php';

if (isset($_POST['register'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // 1. Enkripsi password sebelum disimpan
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // 2. Cek apakah email sudah terdaftar
    $cekEmail = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cekEmail) > 0) {
        echo "<script>alert('Email sudah digunakan!');</script>";
    } else {
        // 3. Simpan ke database (Default role: user)
        $query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_pass', 'user')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Film Recs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center h-screen">

    <div class="bg-gray-800 p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-3xl font-bold text-red-600 mb-6 text-center">Sign Up</h2>
        
        <form action="" method="POST">
            <div class="mb-4">
                <label class="block mb-2 text-sm">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500">
            </div>
            
            <div class="mb-4">
                <label class="block mb-2 text-sm">Email Address</label>
                <input type="email" name="email" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500">
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-sm">Password</label>
                <input type="password" name="password" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500">
            </div>

            <button type="submit" name="register" class="w-full bg-red-600 hover:bg-red-700 font-bold py-2 rounded transition">
                Daftar Sekarang
            </button>
        </form>
        
        <p class="mt-4 text-center text-gray-400 text-sm">
            Sudah punya akun? <a href="login.php" class="text-white hover:underline">Login disini</a>
        </p>
    </div>

</body>
</html>