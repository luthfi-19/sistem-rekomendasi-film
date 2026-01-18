<?php
// Cek session, kalau sudah login lempar ke dashboard
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/film.php");
    } else {
        header("Location: dashboard/index.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Film Recs - Rekomendasi Film Pintar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom Background Image ala Bioskop */
        .hero-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://assets.nflxext.com/ffe/siteui/vlv3/f841d4c7-10e1-40af-bcae-07a3f8dc141a/f6d7434e-d6de-4185-a6d4-c77a2d08737b/US-en-20220502-popsignuptwoweeks-perspective_alpha_website_medium.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-900 text-white font-sans antialiased">

    <div class="hero-bg h-screen flex flex-col items-center justify-center text-center px-4 relative">
        
        <nav class="absolute top-0 left-0 w-full p-6 flex justify-between items-center z-10">
            <h1 class="text-4xl font-bold text-red-600 tracking-wider">NETFLIX KW</h1>
            <a href="login.php" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded font-bold transition">
                Masuk
            </a>
        </nav>

        <div class="max-w-2xl animate-fade-in-up">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Film Tak Terbatas, Rating, dan Rekomendasi Pintar.
            </h1>
            <p class="text-xl md:text-2xl mb-8 font-light">
                Bingung mau nonton apa? Biarkan sistem kami memilihkan film terbaik sesuai seleramu.
            </p>
            
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="register.php" class="bg-red-600 hover:bg-red-700 text-white text-xl font-bold py-4 px-8 rounded flex items-center justify-center gap-2 transition hover:scale-105">
                    Mulai Sekarang <span class="text-2xl">›</span>
                </a>
            </div>
            
            <p class="mt-6 text-gray-400 text-sm">
                Bergabunglah dengan komunitas pecinta film lainnya.
            </p>
        </div>

        <div class="absolute bottom-0 w-full p-4 text-center text-gray-500 text-sm bg-black/50">
            Project Portfolio &copy; <?= date('Y'); ?> - Dibuat dengan PHP Native & Tailwind.
        </div>
    </div>

</body>
</html>