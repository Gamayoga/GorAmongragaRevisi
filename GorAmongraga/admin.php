<?php
include "koneksi.php";

// ========== AKSI VERIFIKASI / HAPUS ==========
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];
    if ($aksi == 'terima') {
        mysqli_query($conn, "UPDATE reservasi SET status='diterima' WHERE id_reservasi='$id'");
    } elseif ($aksi == 'tolak') {
        mysqli_query($conn, "UPDATE reservasi SET status='ditolak' WHERE id_reservasi='$id'");
    } elseif ($aksi == 'hapus') {
        mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi='$id'");
    }
    echo "<script>alert('Perubahan berhasil disimpan!'); window.location='admin.php';</script>";
}

// ========== FILTER STATUS ==========
$where = "";
if (isset($_GET['status']) && $_GET['status'] != "") {
    $status = $_GET['status'];
    $where = "WHERE r.status='$status'";
}

// ========== QUERY DATA ==========
$query = mysqli_query($conn, "
    SELECT 
        r.id_reservasi, r.status, r.bukti_bayar,
        p.nama_penyewa, p.no_hp,
        l.nama_lapangan,
        j.tanggal, j.jam_mulai, j.jam_selesai
    FROM reservasi r
    JOIN penyewa p ON r.id_penyewa = p.id_penyewa
    JOIN jadwal j ON r.id_jadwal = j.id_jadwal
    JOIN lapangan l ON j.id_lapangan = l.id_lapangan
    $where
    ORDER BY r.id_reservasi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Verifikasi Reservasi</title>

<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #0d0d0d;
  color: #eaeaea;
  margin: 0;
  padding: 0;
}

/* === NAVBAR ADMIN === */
.navbar {
  background-color: #1e1e1e;
  padding: 15px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.navbar h1 {
  font-size: 22px;
  color: #1e90ff;
  margin: 0;
}
.navbar .menu {
  display: flex;
  gap: 10px;
}
.navbar a {
  color: #eaeaea;
  text-decoration: none;
  font-weight: 500;
  background: #1e90ff;
  padding: 6px 12px;
  border-radius: 6px;
  transition: 0.3s;
}
.navbar a:hover {
  background: #0077cc;
}

/* === HEADER === */
header {
  text-align: center;
  padding: 25px 0;
  background: #111;
  color: #1e90ff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}

/* === CONTAINER === */
.container {
  width: 90%;
  max-width: 1100px;
  margin: 30px auto;
  background: #111;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.5);
}

/* === FILTER === */
.filter-box {
  text-align: center;
  margin-bottom: 20px;
}
.filter-box select {
  padding: 8px 14px;
  border-radius: 6px;
  border: none;
  background-color: #1a1a1a;
  color: #eaeaea;
  font-weight: 500;
}

/* === TABEL === */
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  padding: 12px;
  text-align: center;
  border: 1px solid #333;
}
th {
  background-color: #1e90ff;
  color: white;
  text-transform: uppercase;
  font-size: 14px;
}
tr:nth-child(even) {
  background-color: #1a1a1a;
}
tr:hover {
  background-color: #222;
}

/* === STATUS === */
.status {
  font-weight: bold;
  text-transform: capitalize;
}
.menunggu { color: #ffc107; }
.diterima { color: #28a745; }
.ditolak { color: #dc3545; }

/* === TOMBOL === */
a.btn {
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  color: white;
  margin: 2px;
  display: inline-block;
  transition: background 0.3s ease;
}
.btn-terima { background-color: #28a745; }
.btn-tolak { background-color: #dc3545; }
.btn-hapus { background-color: #555; }
.btn-terima:hover { background-color: #218838; }
.btn-tolak:hover { background-color: #c82333; }
.btn-hapus:hover { background-color: #777; }

img {
  width: 90px;
  height: auto;
  border-radius: 6px;
  border: 1px solid #333;
}

/* === RESPONSIVE === */
@media (max-width: 768px) {
  table, th, td { font-size: 12px; }
  img { width: 70px; }
}
</style>
</head>

<body>

<div class="navbar">
  <h1>GOR Among Raga - Admin Panel</h1>
  <div class="menu">
    <a href="admin_tambah_jadwal.php">➕ Tambah Jadwal</a>
    <a href="admin_refund.php">💰 Kelola Refund</a>
    <a href="index.php">🏠 Kembali ke Home</a>
  </div>
</div>

<header>
  <h2>Verifikasi & Manajemen Reservasi Lapangan</h2>
</header>

<div class="container">

  <div class="filter-box">
    <form method="GET">
      <label for="status">Filter Status: </label>
      <select name="status" id="status" onchange="this.form.submit()">
        <option value="">Semua</option>
        <option value="menunggu" <?= (isset($_GET['status']) && $_GET['status']=='menunggu') ? 'selected' : '' ?>>Menunggu</option>
        <option value="diterima" <?= (isset($_GET['status']) && $_GET['status']=='diterima') ? 'selected' : '' ?>>Diterima</option>
        <option value="ditolak" <?= (isset($_GET['status']) && $_GET['status']=='ditolak') ? 'selected' : '' ?>>Ditolak</option>
      </select>
    </form>
  </div>

  <table>
    <tr>
      <th>No</th>
      <th>Nama Penyewa</th>
      <th>No. HP</th>
      <th>Lapangan</th>
      <th>Tanggal</th>
      <th>Jam</th>
      <th>Bukti Bayar</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            echo "
            <tr>
              <td>{$no}</td>
              <td>{$row['nama_penyewa']}</td>
              <td>{$row['no_hp']}</td>
              <td>{$row['nama_lapangan']}</td>
              <td>{$row['tanggal']}</td>
              <td>{$row['jam_mulai']} - {$row['jam_selesai']}</td>
              <td><img src='uploads/{$row['bukti_bayar']}' alt='Bukti'></td>
              <td class='status {$row['status']}'>{$row['status']}</td>
              <td>
                <a href='?aksi=terima&id={$row['id_reservasi']}' class='btn btn-terima'>Terima</a>
                <a href='?aksi=tolak&id={$row['id_reservasi']}' class='btn btn-tolak'>Tolak</a>
                <a href='?aksi=hapus&id={$row['id_reservasi']}' class='btn btn-hapus' onclick='return confirm(\"Yakin ingin hapus data ini?\")'>Hapus</a>
              </td>
            </tr>";
            $no++;
        }
    } else {
        echo "<tr><td colspan='9'>Belum ada data reservasi.</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
