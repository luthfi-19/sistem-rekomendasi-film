<?php 
// Ubah angka desimal panjang jadi 1 angka di belakang koma (misal 8.3333 -> 8.3)
$rating = number_format($film['avg_rating'], 1); 

// Tentukan warna border berdasarkan rating
$borderColor = 'border-gray-700';
if($rating >= 8.0) $borderColor = 'border-green-500'; // Rating Bagus
else if($rating >= 5.0) $borderColor = 'border-yellow-500'; // Rating Menengah
else if($rating > 0) $borderColor = 'border-red-500'; // Rating Jelek
?>

<div class="group bg-gray-800 rounded-lg overflow-hidden shadow-lg hover:scale-105 hover:shadow-2xl transition duration-300 relative border-b-4 <?= $borderColor; ?>">
    
    <div class="relative overflow-hidden">
        <img src="../uploads/poster/<?= $film['poster']; ?>" class="w-full h-72 object-cover group-hover:opacity-75 transition">
        
        <div class="absolute top-2 right-2 bg-black/70 backdrop-blur-sm text-yellow-400 text-xs font-bold px-2 py-1 rounded flex items-center gap-1">
            <span>⭐</span> <?= ($rating > 0) ? $rating : '-'; ?>
        </div>
    </div>

    <div class="p-4">
        <h3 class="font-bold text-white text-lg truncate mb-1" title="<?= $film['title']; ?>">
            <?= $film['title']; ?>
        </h3>
        
        <div class="flex justify-between items-center text-xs text-gray-400 mb-3">
            <span><?= $film['release_year']; ?></span>
            <span class="border border-gray-600 px-2 py-0.5 rounded bg-gray-700"><?= $film['genre']; ?></span>
        </div>

        <a href="rating.php?film_id=<?= $film['id']; ?>" class="block w-full text-center bg-gray-700 hover:bg-red-600 text-gray-200 hover:text-white py-2 rounded text-sm font-semibold transition">
            Lihat & Beri Nilai
        </a>
    </div>
</div>