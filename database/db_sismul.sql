-- ============================================================
-- DATABASE: db_sismul
-- PROJECT : Katalog Wisata JELAJAHI - SISMUL CRUD CI4
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_sismul`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_sismul`;

-- -----------------------------------------------------------
-- Tabel: galleries
-- -----------------------------------------------------------
DROP TABLE IF EXISTS `galleries`;

CREATE TABLE `galleries` (
  `id`          INT(11)       NOT NULL AUTO_INCREMENT,
  `judul`       VARCHAR(255)  NOT NULL,
  `deskripsi`   TEXT          DEFAULT NULL,
  `kategori`    VARCHAR(100)  DEFAULT NULL,
  `fotografer`  VARCHAR(100)  DEFAULT NULL,
  `gambar`      VARCHAR(255)  DEFAULT NULL,
  `created_at`  DATETIME      DEFAULT NULL,
  `updated_at`  DATETIME      DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 10 Destinasi Wisata Indonesia (dengan gambar URL)
-- -----------------------------------------------------------
INSERT INTO `galleries` (`judul`, `deskripsi`, `kategori`, `fotografer`, `gambar`, `created_at`, `updated_at`) VALUES
('Raja Ampat', 'Raja Ampat adalah gugusan kepulauan yang terletak di ujung barat laut Pulau Papua. Kepulauan ini merupakan salah satu destinasi diving terbaik di dunia dengan lebih dari 1.500 spesies ikan, 537 jenis karang, dan 700 jenis moluska. Keindahan bawah lautnya yang memukau menjadikan Raja Ampat sebagai surga bagi para penyelam dan pencinta alam. Selain keindahan bawah laut, Raja Ampat juga menawarkan panorama daratan yang luar biasa dengan tebing-tebing karst yang menjulang, laguna biru jernih, dan hutan tropis yang masih asri.', 'Pantai', 'Papua Barat Daya', 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?w=600&h=400&fit=crop', NOW(), NOW()),

('Gunung Bromo', 'Gunung Bromo adalah gunung berapi aktif yang terletak di Kabupaten Probolinggo, Jawa Timur. Dengan ketinggian 2.329 meter di atas permukaan laut, Bromo terkenal dengan pemandangan matahari terbitnya yang spektakuler. Lautan pasir seluas 10 km persegi yang mengelilingi kawah menciptakan lanskap unik yang menyerupai permukaan bulan. Wisatawan dapat menikmati sunrise dari Penanjakan, berkuda melintasi lautan pasir, atau mendaki ke bibir kawah untuk menyaksikan asap belerang yang mengepul.', 'Gunung', 'Jawa Timur', 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?w=600&h=400&fit=crop', NOW(), NOW()),

('Candi Borobudur', 'Candi Borobudur adalah candi Buddha terbesar di dunia yang dibangun pada abad ke-9 Masehi oleh dinasti Sailendra. Terletak di Magelang, Jawa Tengah, candi ini memiliki 2.672 panel relief dan 504 arca Buddha. Borobudur terdiri dari 10 tingkat yang melambangkan filosofi Buddhisme, dari Kamadhatu (dunia nafsu) hingga Arupadhatu (dunia tanpa bentuk). Pada tahun 1991, UNESCO menetapkan Borobudur sebagai Warisan Budaya Dunia. Pemandangan sunrise dari puncak candi dengan latar Gunung Merapi dan Merbabu menjadi daya tarik utama.', 'Candi', 'Jawa Tengah', 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?w=600&h=400&fit=crop', NOW(), NOW()),

('Danau Toba', 'Danau Toba adalah danau vulkanik terbesar di dunia yang terletak di Sumatera Utara. Danau ini terbentuk akibat letusan super vulkanik sekitar 74.000 tahun yang lalu. Dengan luas 1.130 km persegi dan kedalaman hingga 505 meter, Danau Toba menjadi salah satu keajaiban alam Indonesia. Di tengah danau terdapat Pulau Samosir, pulau vulkanik terbesar di dalam danau. Wisatawan dapat menikmati keindahan alam, budaya Batak yang kaya, serta keramahan penduduk lokal. Air danau yang biru jernih dengan dikelilingi perbukitan hijau menciptakan panorama yang memesona.', 'Danau', 'Sumatera Utara', 'https://images.unsplash.com/photo-1580619305218-8423a7ef79b4?w=600&h=400&fit=crop', NOW(), NOW()),

('Tanah Lot Bali', 'Tanah Lot adalah formasi batu laut yang terkenal di Bali, menjadi rumah bagi pura kuno Pura Tanah Lot. Pura ini dibangun pada abad ke-16 oleh seorang pendeta Hindu bernama Dang Hyang Nirartha. Terletak di atas batu karang besar di tengah laut, Tanah Lot menawarkan pemandangan sunset yang spektakuler dan menjadi salah satu ikon pariwisata Bali. Saat air laut surut, pengunjung dapat berjalan menuju dasar batu karang. Legenda menyebutkan bahwa ular laut suci menjaga pura ini dari roh-roh jahat dan penyusup.', 'Pantai', 'Bali', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&h=400&fit=crop', NOW(), NOW()),

('Taman Nasional Komodo', 'Taman Nasional Komodo terletak di Nusa Tenggara Timur dan menjadi habitat asli komodo (Varanus komodoensis), kadal terbesar di dunia. Taman nasional ini mencakup tiga pulau utama: Komodo, Rinca, dan Padar, serta beberapa pulau kecil lainnya. Selain komodo, taman ini juga menyimpan kekayaan biodiversitas laut yang luar biasa dengan terumbu karang berwarna-warni. Pulau Padar dengan tiga pantai berbeda warna (pink, putih, dan hitam) menjadi spot foto ikonik. UNESCO menetapkannya sebagai Situs Warisan Dunia pada tahun 1991.', 'Pulau', 'Nusa Tenggara Timur', 'https://images.unsplash.com/photo-1518709766631-a6a7f45921c3?w=600&h=400&fit=crop', NOW(), NOW()),

('Kawah Ijen', 'Kawah Ijen adalah kompleks gunung berapi yang terletak di perbatasan Kabupaten Banyuwangi dan Bondowoso, Jawa Timur. Terkenal dengan fenomena api biru (blue fire) yang hanya bisa disaksikan pada malam hari, Kawah Ijen menjadi destinasi unik di dunia. Danau kawah berwarna toska dengan luas sekitar 1 km persegi merupakan danau asam terbesar di dunia. Para penambang belerang tradisional yang bekerja di kawah menjadi pemandangan yang menakjubkan sekaligus menyentuh. Pendakian biasanya dimulai pukul 01.00 dini hari untuk menyaksikan blue fire sebelum sunrise.', 'Gunung', 'Jawa Timur', 'https://images.unsplash.com/photo-1621832948303-34e4b6e67d5e?w=600&h=400&fit=crop', NOW(), NOW()),

('Nusa Penida', 'Nusa Penida adalah pulau kecil di sebelah tenggara Bali yang terkenal dengan tebing-tebing dramatis dan pantai-pantai eksotis. Kelingking Beach dengan tebing berbentuk T-Rex menjadi ikon Nusa Penida yang mendunia. Selain itu, terdapat Angel Billabong (kolam alami infinity di tepi laut), Broken Beach (lengkungan batu alam), dan Crystal Bay yang jernih. Perairan Nusa Penida juga menjadi habitat pari manta dan ikan mola-mola yang menjadi incaran para penyelam. Pulau ini menawarkan pengalaman alam yang masih asli dan belum terlalu komersial.', 'Pantai', 'Bali', 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=600&h=400&fit=crop', NOW(), NOW()),

('Tana Toraja', 'Tana Toraja adalah kabupaten di Sulawesi Selatan yang terkenal dengan budaya uniknya, terutama upacara pemakaman Rambu Solo yang spektakuler. Masyarakat Toraja memiliki rumah adat Tongkonan yang ikonik dengan atap melengkung menyerupai perahu atau tanduk kerbau. Kuburan batu di tebing (Londa dan Lemo) dengan deretan patung Tau-Tau yang menghadap keluar menjadi pemandangan yang menarik. Lanskap alam Toraja berupa perbukitan hijau dengan sawah bertingkat yang indah. Kopi Toraja yang terkenal di dunia juga menjadi daya tarik bagi para pecinta kopi.', 'Desa Wisata', 'Sulawesi Selatan', 'https://images.unsplash.com/photo-1580655653885-65763b2597d0?w=600&h=400&fit=crop', NOW(), NOW()),

('Labuan Bajo', 'Labuan Bajo adalah kota pelabuhan kecil di ujung barat Pulau Flores, Nusa Tenggara Timur. Kota ini menjadi pintu gerbang menuju Taman Nasional Komodo dan dikenal dengan keindahan alamnya yang memukau. Sunset di Labuan Bajo dianggap sebagai salah satu yang terindah di Indonesia. Wisatawan dapat melakukan island hopping ke pulau-pulau sekitar, snorkeling di perairan jernih, atau mengunjungi Gua Rangko dengan kolam air asin di dalamnya. Labuan Bajo telah berkembang menjadi destinasi wisata premium dengan berbagai resort dan restoran berkualitas internasional.', 'Kota', 'Nusa Tenggara Timur', 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?w=600&h=400&fit=crop', NOW(), NOW());
