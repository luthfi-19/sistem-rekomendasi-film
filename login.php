<?php
session_start(); // Wajib ada di baris pertama untuk menggunakan session
require_once 'config/database.php';

// Jika sudah login, langsung alihkan (tidak perlu login lagi)
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/film.php");
    } else {
        header("Location: dashboard/index.php");
    }
    exit;
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // 1. Cari user berdasarkan email
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // 2. Cek kecocokan password
        if (password_verify($pass, $row['password'])) {
            // 3. Set Session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['role']    = $row['role'];

            // 4. Redirect sesuai Role
            if ($row['role'] == 'admin') {
                header("Location: admin/film.php");
            } else {
                header("Location: dashboard/index.php");
            }
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Film Recs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center h-screen">

    <div class="bg-gray-800 p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-3xl font-bold text-red-600 mb-6 text-center">Login</h2>

        <?php if(isset($error)): ?>
            <p class="text-red-500 text-center mb-4 italic">Email atau Password salah!</p>
        <?php endif; ?>
        
        <form action="" method="POST">
            <div class="mb-4">
                <label class="block mb-2 text-sm">Email Address</label>
                <input type="email" name="email" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500">
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-sm">Password</label>
                <input type="password" name="password" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-red-500">
            </div>

            <button type="submit" name="login" class="w-full bg-red-600 hover:bg-red-700 font-bold py-2 rounded transition">
                Masuk
            </button>
        </form>
        
        <p class="mt-4 text-center text-gray-400 text-sm">
            Belum punya akun? <a href="register.php" class="text-white hover:underline">Daftar disini</a>
        </p>
    </div>

</body>
</html>