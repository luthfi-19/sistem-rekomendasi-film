-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 18, 2026 at 09:39 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_film_recommendation`
--

-- --------------------------------------------------------

--
-- Table structure for table `films`
--

CREATE TABLE `films` (
  `id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `description` text,
  `release_year` year DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `films`
--

INSERT INTO `films` (`id`, `title`, `genre`, `description`, `release_year`, `poster`, `created_at`) VALUES
(5, 'The Dark Knight', 'Action', 'Ketika ancaman yang dikenal sebagai Joker muncul dari masa lalu kelamnya, dia mendatangkan malapetaka dan kekacauan pada orang-orang Gotham. The Dark Knight harus menerima salah satu ujian psikologis dan fisik terbesar dalam kemampuannya untuk melawan ketidakadilan demi menyelamatkan kota.', 2008, 'the_dark_knight.jpg', '2026-01-18 08:50:24'),
(6, 'Mad Max: Fury Road', 'Action', 'Di dunia pasca-apokaliptik yang keras, Max bekerja sama dengan Furiosa untuk melarikan diri dari pemimpin sekte yang kejam dalam sebuah pengejaran menggunakan kendaraan lapis baja melintasi gurun yang tandus dan mematikan.', 2015, 'mad_max_fury_road.jpg', '2026-01-18 08:50:24'),
(7, 'John Wick', 'Action', 'Seorang mantan pembunuh bayaran legendaris terpaksa kembali ke dunia kriminal bawah tanah yang ia tinggalkan setelah sekelompok gangster mencuri mobil kesayangannya dan membunuh anjing pemberian mendiang istrinya.', 2014, 'john_wick.jpg', '2026-01-18 08:50:24'),
(8, 'Gladiator', 'Action', 'Seorang mantan jenderal Romawi bersiap membalas dendam terhadap kaisar korup yang membunuh keluarganya dan mengirimnya ke perbudakan. Dia bertarung sebagai gladiator hingga mendapatkan popularitas untuk menantang kekuasaan kaisar.', 2000, 'gladiator.jpg', '2026-01-18 08:50:24'),
(9, 'The Raid', 'Action', 'Sebuah tim S.W.A.T. terjebak di dalam gedung apartemen kumuh yang dikuasai oleh gembong narkoba kejam dan pasukan pembunuhnya. Mereka harus berjuang menaiki setiap lantai untuk bertahan hidup dan menyelesaikan misi.', 2011, 'the_raid.jpg', '2026-01-18 08:50:24'),
(10, 'Avengers: Endgame', 'Action', 'Setelah peristiwa menghancurkan di Infinity War, alam semesta hancur akibat ulah Thanos. Dengan bantuan sekutu yang tersisa, Avengers berkumpul sekali lagi untuk membatalkan tindakan Thanos dan memulihkan keseimbangan alam semesta.', 2019, 'avengers_endgame.jpg', '2026-01-18 08:50:24'),
(11, 'Mission: Impossible - Fallout', 'Action', 'Ethan Hunt dan tim IMF-nya, bersama dengan beberapa sekutu yang sudah dikenal, berpacu dengan waktu setelah sebuah misi yang melibatkan plutonium curian berakhir salah, mengancam keselamatan dunia dari serangan nuklir.', 2018, 'mi_fallout.jpg', '2026-01-18 08:50:24'),
(12, 'Top Gun: Maverick', 'Action', 'Setelah lebih dari tiga puluh tahun mengabdi sebagai salah satu penerbang top Angkatan Laut, Pete Mitchell berada di tempat yang semestinya, mendobrak batasan sebagai pilot uji yang berani dan melatih detasemen lulusan Top Gun untuk misi khusus.', 2022, 'top_gun_maverick.jpg', '2026-01-18 08:50:24'),
(13, 'Terminator 2: Judgment Day', 'Action', 'Sebuah cyborg, identik dengan yang gagal membunuh Sarah Connor, kini harus melidungi putranya yang berusia sepuluh tahun, John Connor, dari cyborg yang lebih canggih dan kuat yang dikirim dari masa depan untuk membunuhnya.', 1991, 'terminator_2.jpg', '2026-01-18 08:50:24'),
(14, 'Die Hard', 'Action', 'Seorang perwira NYPD mencoba menyelamatkan istrinya dan beberapa orang lain yang disandera oleh teroris Jerman saat pesta Natal di Nakatomi Plaza di Los Angeles, menggunakan kecerdikan dan keahlian tempurnya.', 1988, 'die_hard.jpg', '2026-01-18 08:50:24'),
(15, 'The Shawshank Redemption', 'Drama', 'Dua pria yang dipenjara menjalin persahabatan selama bertahun-tahun, menemukan pelipur lara dan penebusan akhirnya melalui tindakan kesopanan biasa. Andy Dufresne, seorang bankir yang dihukum karena kejahatan yang tidak dilakukannya, merencanakan pelarian yang rumit.', 1994, 'shawshank_redemption.jpg', '2026-01-18 09:17:53'),
(16, 'The Godfather', 'Drama', 'Patriark penuaan dari dinasti kejahatan terorganisir mentransfer kendali kekaisaran rahasianya kepada putranya yang enggan. Film ini menggambarkan transformasi Michael Corleone dari orang luar keluarga yang enggan menjadi bos mafia yang kejam.', 1972, 'the_godfather.jpg', '2026-01-18 09:17:53'),
(17, 'Parasite', 'Drama', 'Keserakahan dan diskriminasi kelas mengancam hubungan simbiosis yang baru terbentuk antara keluarga Park yang kaya raya dan klan Kim yang miskin namun cerdik, yang menyusup ke rumah tangga tersebut sebagai pekerja terampil.', 2019, 'parasite.jpg', '2026-01-18 09:17:53'),
(18, 'Forrest Gump', 'Drama', 'Seorang pria dengan IQ rendah namun berhati emas menyaksikan dan tanpa disadari memengaruhi beberapa peristiwa sejarah yang menentukan di paruh kedua abad ke-20 di Amerika Serikat, sambil mengejar cinta sejatinya, Jenny.', 1994, 'forrest_gump.jpg', '2026-01-18 09:17:53'),
(19, 'Schindler\'s List', 'Drama', 'Di Polandia yang diduduki Jerman selama Perang Dunia II, industrialis Oskar Schindler perlahan mulai khawatir akan keselamatan tenaga kerja Yahudinya setelah menyaksikan penganiayaan mereka oleh Nazi, dan berupaya menyelamatkan mereka.', 1993, 'schindlers_list.jpg', '2026-01-18 09:17:53'),
(20, 'Laskar Pelangi', 'Drama', 'Kisah inspiratif tentang sekelompok anak-anak dari keluarga miskin di Belitung yang berjuang untuk mendapatkan pendidikan di sebuah sekolah Muhammadiyah yang hampir roboh, didukung oleh guru-guru yang berdedikasi tinggi.', 2008, 'laskar_pelangi.jpg', '2026-01-18 09:17:53'),
(21, 'Joker', 'Drama', 'Di Gotham City, komedian stand-up yang gagal dan bermasalah secara mental, Arthur Fleck, diabaikan dan dianiaya oleh masyarakat. Dia kemudian memulai spiral revolusi berdarah dan kejahatan yang membawanya berhadapan dengan alter egonya: The Joker.', 2019, 'joker.jpg', '2026-01-18 09:17:53'),
(22, 'Titanic', 'Drama', 'Seorang bangsawan berusia tujuh belas tahun jatuh cinta dengan seorang seniman yang baik hati namun miskin di atas kapal R.M.S. Titanic yang mewah namun bernasib sial. Kisah cinta mereka diuji saat kapal menabrak gunung es di Samudra Atlantik.', 1997, 'titanic.jpg', '2026-01-18 09:17:53'),
(23, '12 Angry Men', 'Drama', 'Seorang juri tunggal dalam persidangan pembunuhan berupaya mencegah kegagalan keadilan dengan memaksa rekan-rekannya mempertimbangkan kembali bukti-bukti. Drama ruang sidang yang intens mengeksplorasi prasangka dan konsensus manusia.', 1957, '12_angry_men.jpg', '2026-01-18 09:17:53'),
(24, 'Fight Club', 'Drama', 'Seorang pekerja kantoran yang menderita insomnia dan pembuat sabun yang karismatik membentuk klub pertarungan bawah tanah yang berkembang menjadi sesuatu yang jauh lebih besar dan berbahaya, menantang status quo masyarakat konsumerisme.', 1999, 'fight_club.jpg', '2026-01-18 09:17:53'),
(25, 'The Conjuring', 'Horror', 'Penyelidik paranormal Ed dan Lorraine Warren bekerja untuk membantu keluarga yang diteror oleh kehadiran gelap di rumah pertanian mereka di Rhode Island pada tahun 1971. Kasus ini menjadi salah satu yang paling mengerikan dalam karir mereka.', 2013, 'the_conjuring.jpg', '2026-01-18 09:34:58'),
(26, 'Pengabdi Setan', 'Horror', 'Setelah sakit aneh selama 3 tahun, Ibu akhirnya meninggal dunia. Bapak lalu memutuskan untuk kerja di luar kota meninggalkan anak-anak. Tak lama kemudian, anak-anak merasa bahwa Ibu kembali berada di rumah. Situasi semakin mencekam ketika mereka mengetahui kebenaran kelam tentang keluarga mereka.', 2017, 'pengabdi_setan.jpg', '2026-01-18 09:34:58'),
(27, 'Get Out', 'Horror', 'Seorang pemuda Afrika-Amerika mengunjungi perkebunan keluarga pacar kulit putihnya pada akhir pekan, di mana ketidaknyamanan yang awalnya dia rasakan tentang penerimaan mereka berubah menjadi penemuan kebenaran yang mengerikan dan mengancam nyawa.', 2017, 'get_out.jpg', '2026-01-18 09:34:58'),
(28, 'Hereditary', 'Horror', 'Setelah kematian ibu pemimpin keluarga, sebuah keluarga yang berduka dihantui oleh kejadian tragis dan mengganggu, dan mulai mengungkap rahasia gelap leluhur mereka serta nasib buruk yang telah mereka warisi secara turun-temurun.', 2018, 'hereditary.jpg', '2026-01-18 09:34:58'),
(29, 'It', 'Horror', 'Di musim panas 1989, sekelompok anak-anak yang diintimidasi bersatu untuk menghancurkan monster yang dapat berubah bentuk, yang menyamar sebagai badut dan memangsa anak-anak di kota kecil Derry, Maine setiap 27 tahun sekali.', 2017, 'it.jpg', '2026-01-18 09:34:58'),
(30, 'A Quiet Place', 'Horror', 'Sebuah keluarga harus menjalani hidup dalam keheningan total untuk bersembunyi dari makhluk yang berburu menggunakan suara ultra-sensitif. Setiap suara yang dibuat bisa berarti kematian bagi mereka.', 2018, 'a_quiet_place.jpg', '2026-01-18 09:34:58'),
(31, 'The Shining', 'Horror', 'Sebuah keluarga menuju ke hotel terisolasi untuk musim dingin di mana kehadiran jahat mempengaruhi ayah menjadi kekerasan, sementara putranya yang memiliki kemampuan psikis melihat hal-hal mengerikan dari masa lalu dan masa depan.', 1980, 'the_shining.jpg', '2026-01-18 09:34:58'),
(32, 'Insidious', 'Horror', 'Sebuah keluarga berusaha mencegah roh jahat menjebak anak mereka yang sedang koma di alam yang disebut The Further. Mereka meminta bantuan paranormal untuk menyelamatkan jiwa anak tersebut sebelum diambil alih oleh entitas iblis.', 2010, 'insidious.jpg', '2026-01-18 09:34:58'),
(33, 'The Ring', 'Horror', 'Seorang jurnalis harus menyelidiki kaset video misterius yang tampaknya menyebabkan kematian siapa pun yang menontonnya dalam waktu tujuh hari. Dia berpacu dengan waktu untuk menyelamatkan dirinya dan putranya setelah menonton kaset tersebut.', 2002, 'the_ring.jpg', '2026-01-18 09:34:58'),
(34, 'Halloween', 'Horror', 'Lima belas tahun setelah membunuh saudara perempuannya pada malam Halloween, Michael Myers melarikan diri dari rumah sakit jiwa dan kembali ke kota kecil Haddonfield, Illinois, untuk membunuh lagi, menargetkan seorang remaja bernama Laurie Strode.', 1978, 'halloween.jpg', '2026-01-18 09:34:58');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `film_id` int DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `review` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(6, 'Luthfi', 'mluthfiramadhan029@gmail.com', '$2y$10$HZm9yrxEftHfOij9DuJ34.PYBFD9MKLvSbD7zUHulCgGnmw5NWtaG', 'admin', '2026-01-18 07:53:27'),
(7, 'usep', '12345@gmail.com', '$2y$10$Ebc2YElDo/QLXcRIszGOw.4C0ZrejIWG7KbaPOjtS/ziQ4v08eCU.', 'user', '2026-01-18 09:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `user_genres`
--

CREATE TABLE `user_genres` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_genres`
--

INSERT INTO `user_genres` (`id`, `user_id`, `genre`) VALUES
(7, 7, 'Drama');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `film_id` (`film_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_genres`
--
ALTER TABLE `user_genres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `films`
--
ALTER TABLE `films`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_genres`
--
ALTER TABLE `user_genres`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_genres`
--
ALTER TABLE `user_genres`
  ADD CONSTRAINT `user_genres_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
