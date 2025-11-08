<?php
include "koneksi.php";

// Ambil daftar lapangan untuk dropdown
$lapangan = mysqli_query($conn, "SELECT * FROM lapangan");

// Jika form dikirim
if (isset($_POST['submit'])) {
    $id_lapangan = $_POST['id_lapangan'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    mysqli_query($conn, "INSERT INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status)
                         VALUES ('$id_lapangan', '$tanggal', '$jam_mulai', '$jam_selesai', 'tersedia')");

    echo "<script>alert('Jadwal berhasil ditambahkan!'); window.location='admin.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Jadwal Lapangan</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #0d0d0d;
  color: #eaeaea;
  margin: 0;
  padding: 0;
}
.container {
  width: 90%;
  max-width: 600px;
  background: #111;
  margin: 50px auto;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.5);
}
h2 {
  text-align: center;
  color: #1e90ff;
}
label {
  display: block;
  margin-top: 15px;
}
input, select {
  width: 100%;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #333;
  background-color: #1a1a1a;
  color: #eaeaea;
  margin-top: 5px;
}
button {
  margin-top: 20px;
  width: 100%;
  padding: 10px;
  background-color: #1e90ff;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
}
button:hover {
  background-color: #0077cc;
}
a {
  display: block;
  margin-top: 15px;
  text-align: center;
  color: #1e90ff;
  text-decoration: none;
}
</style>
</head>
<body>

<div class="container">
  <h2>Tambah Jadwal Lapangan</h2>
  <form method="POST">
    <label>Pilih Lapangan:</label>
    <select name="id_lapangan" required>
      <option value="">-- Pilih Lapangan --</option>
      <?php while ($row = mysqli_fetch_assoc($lapangan)) { ?>
        <option value="<?= $row['id_lapangan']; ?>"><?= $row['nama_lapangan']; ?></option>
      <?php } ?>
    </select>

    <label>Tanggal:</label>
    <input type="date" name="tanggal" required>

    <label>Jam Mulai:</label>
    <input type="time" name="jam_mulai" required>

    <label>Jam Selesai:</label>
    <input type="time" name="jam_selesai" required>

    <button type="submit" name="submit">Simpan Jadwal</button>
  </form>

  <a href="admin.php">← Kembali ke Panel Admin</a>
</div>

</body>
</html>
