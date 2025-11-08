<?php
// Panggil koneksi database
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GOR AMONG RAGA - Sistem Reservasi Lapangan</title>

<style>
/* === RESET DASAR === */
html, body {
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  scroll-behavior: smooth;
  font-family: 'Poppins', sans-serif;
  background-color: #0d0d0d;
  color: #eaeaea;
}

/* === NAVBAR === */
header {
  position: fixed;
  top: 0; left: 0; right: 0;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 60px;
  z-index: 1000;
  box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}

.logo {
  font-size: 22px;
  font-weight: bold;
  color: #1e90ff;
}

nav a {
  margin: 0 15px;
  text-decoration: none;
  color: #eaeaea;
  font-weight: 500;
  transition: color 0.3s ease;
}

nav a:hover {
  color: #1e90ff;
}

/* === HERO SECTION === */
.hero {
  position: relative;
  width: 100vw;
  height: 100vh;
  background: 
    linear-gradient(to bottom, rgba(0,0,0,0.2) 40%, rgba(0,0,0,0.8) 100%), 
    url('gambar/lapangan10.jpg') no-repeat center center/cover;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
  color: #fff;
  overflow: hidden;
}

/* Overlay tambahan agar teks makin jelas */
.hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.4);
  z-index: 1;
}

/* Pastikan teks di atas overlay */
.hero h1,
.hero p {
  position: relative;
  z-index: 2;
}

/* Teks utama */
.hero h1 {
  font-family: 'Poppins', sans-serif;
  font-size: 64px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 2px;
  color: #fff;
  text-shadow: 0 6px 18px rgba(0,0,0,0.9);
}


/* Subteks */
.hero p {
  font-size: 22px;
  font-weight: 400;
  color: #f1f1f1;
  margin-top: 15px;
  text-shadow: 0 3px 8px rgba(0,0,0,0.8);
  animation: fadeInUp 1.3s ease-out;
}


@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}



section {
  padding: 80px 60px;
  max-width: 1200px;
  margin: auto;
  box-sizing: border-box;
  background-color: #111;
  color: #ddd;
  border-radius: 10px;
}

section h2 {
  text-align: center;
  color: #1e90ff;
  margin-bottom: 40px;
  font-size: 32px;
}
/* === TENTANG KAMI === */
.tentang {
  position: relative;
  padding: 80px 60px;
  max-width: 1200px;
  margin: auto;
  color: #ddd;
  text-align: center;
  border-radius: 10px;
  overflow: hidden;
  z-index: 1;
}

/* Gambar background blur kiri-kanan */
.tentang::before {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: url('gambar/latar.jpg') center/cover no-repeat;
  filter: blur(15px) brightness(0.3);
  transform: scale(1.1);
  z-index: -1;
}

/* Supaya teks tetap terbaca */
.tentang h2, 
.tentang p {
  position: relative;
  z-index: 2;
}

/* === TENTANG KAMI === */
.tentang p {
  font-size: 18px;
  line-height: 1.6;
  text-align: center;
  max-width: 900px;
  margin: 0 auto;
}

/* === GALERI === */
.galeri-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
}

.galeri-grid img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.5);
  transition: transform 0.3s ease;
}

.galeri-grid img:hover {
  transform: scale(1.05);
}

/* === BOOKING === */
.booking {
  background-color: #1a1a1a;
  border-radius: 10px;
  padding: 60px;
}

.container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
}

.card {
  background: #222;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
  text-align: center;
  transition: transform 0.2s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 14px rgba(0,0,0,0.5);
}

.card h3 {
  color: #1e90ff;
}

.card p {
  color: #ccc;
}

.btn {
  display: inline-block;
  background-color: #1e90ff;
  color: white;
  padding: 8px 16px;
  border-radius: 6px;
  text-decoration: none;
  transition: background 0.3s ease;
}

.btn:hover {
  background-color: #0077cc;
}

/* === KONTAK === */
.kontak {
  text-align: center;
  background: linear-gradient(180deg, #0d0d0d, #000);
  color: white;
  padding: 60px 20px;
  border-radius: 0;
}

.kontak p {
  font-size: 18px;
  margin: 6px 0;
}
</style>
</head>

<body>

<!-- Navbar -->
<header>
  <div class="logo">GOR AMONG RAGA</div>
  <nav>
    <a href="#home">Home</a>
    <a href="#tentang">Tentang Kami</a>
    <a href="#galeri">Galeri</a>
    <a href="#booking">Booking & Jadwal</a>
    <a href="#kontak">Kontak</a>
  </nav>
</header>

<!-- Hero -->
<div id="home" class="hero">
  <h1>Selamat Datang di GOR AMONG RAGA</h1>
  <p>Tempat terbaik untuk olahraga dan reservasi lapangan modern</p>
</div>

<!-- Tentang Kami -->
<section id="tentang" class="tentang">
  <h2>Tentang Kami</h2>
  <p>GOR Among Raga merupakan pusat kegiatan olahraga yang berdiri dengan tujuan untuk mendukung gaya hidup sehat dan aktif bagi masyarakat Bengkalis dan sekitarnya. Kami menyediakan berbagai fasilitas olahraga seperti lapangan futsal, badminton, tenis, basket, dan voli dengan standar yang nyaman, aman, dan terawat.

Dengan hadirnya sistem reservasi lapangan berbasis web ini, kami berkomitmen memberikan kemudahan bagi masyarakat dalam melakukan pemesanan lapangan kapan pun dan di mana pun tanpa perlu datang langsung ke lokasi. Cukup melalui beberapa langkah sederhana, pengguna dapat memilih jadwal, melakukan pembayaran, dan langsung mendapatkan konfirmasi pemesanan.

Kami percaya bahwa olahraga bukan hanya tentang kompetisi, tetapi juga tentang kebersamaan, kesehatan, dan semangat positif. Karena itu, seluruh tim GOR Among Raga selalu berusaha memberikan pelayanan terbaik agar setiap pengunjung mendapatkan pengalaman berolahraga yang menyenangkan dan berkesan.

Mari jadikan GOR Among Raga sebagai pilihan utama Anda untuk berolahraga, beraktivitas, dan membangun gaya hidup yang lebih sehat bersama keluarga, teman, maupun komunitas Anda.</p>
</section>

<!-- Galeri -->
<section id="galeri" class="galeri">
  <h2>Galeri Lapangan</h2>
  <div class="galeri-grid">
    <img src="gambar/badminton.jpg" alt="Lapangan Badminton">
    <img src="gambar/futsal.jpg" alt="Lapangan Futsal">
    <img src="gambar/basket.jpg" alt="Lapangan Basket">
    <img src="gambar/voli.jpg" alt="Lapangan Voli">
  </div>
</section>

<!-- Booking -->
<section id="booking" class="booking">
  <h2>Booking & Jadwal</h2>
  <?php
    $result = mysqli_query($conn, "SELECT * FROM lapangan");
    echo "<div class='container'>";
    while ($row = mysqli_fetch_assoc($result)) {
      echo "
        <div class='card'>
          <h3>{$row['nama_lapangan']}</h3>
          <p>Rp " . number_format($row['harga_per_jam'],0,',','.') . " / jam</p>
          <p>{$row['deskripsi']}</p>
          <a href='jadwal.php?id={$row['id_lapangan']}' class='btn'>Lihat Jadwal</a>
        </div>
      ";
    }
    echo "</div>";
  ?>
</section>

<!-- Kontak -->
<section id="kontak" class="kontak">
  <h2>Kontak Kami</h2>
  <p>📍 Alamat: Jalan Gajah Mada No.12, Bengkalis, Riau</p>
  <p>📞 Telepon: 0812-3456-7890</p>
  <p>🕒 Jam Operasional: 08.00 - 21.00 WIB</p>
</section>

</body>
</html>
