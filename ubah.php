<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM kamar WHERE id_kamar='$id'");
$row = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Ubah Data Kamar</title>
  <style>
    body {font-family: Arial; background: #f5f6fa; margin: 40px;}
    form {background: #fff; padding: 20px; border-radius: 10px; width: 400px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
    input, button {width: 100%; padding: 10px; margin: 8px 0;}
    button {background: #2ecc71; color: white; border: none; border-radius: 5px;}
  </style>
</head>
<body>
  <h2 align="center">Ubah Data Kamar</h2>
  <form method="POST">
    <label>Nomor Kamar:</label>
    <input type="number" name="nomor_kamar" value="<?= $row['nomor_kamar']; ?>" required>

    <label>Nama Tamu:</label>
    <input type="text" name="nama_tamu" value="<?= $row['nama_tamu']; ?>" required>

    <label>Tanggal Checkin:</label>
    <input type="date" name="tanggal_checkin" value="<?= $row['tanggal_checkin']; ?>" required>

    <label>Tanggal Checkout:</label>
    <input type="date" name="tanggal_checkout" value="<?= $row['tanggal_checkout']; ?>">

    <label>Harga:</label>
    <input type="text" name="harga" value="<?= $row['harga']; ?>" required>

    <button type="submit" name="ubah">Simpan Perubahan</button>
  </form>
</body>
</html>

<?php
if (isset($_POST['ubah'])) {
  $nomor = $_POST['nomor_kamar'];
  $nama = $_POST['nama_tamu'];
  $checkin = $_POST['tanggal_checkin'];
  $checkout = $_POST['tanggal_checkout'];
  $harga = $_POST['harga'];

  $update = mysqli_query($koneksi, "UPDATE kamar SET 
      nomor_kamar='$nomor',
      nama_tamu='$nama',
      tanggal_checkin='$checkin',
      tanggal_checkout='$checkout',
      harga='$harga'
      WHERE id_kamar='$id'");

  if ($update) {
    echo "<script>alert('Data berhasil diubah!'); window.location='index.php';</script>";
  } else {
    echo "<p style='color:red;'>Gagal ubah data: " . mysqli_error($koneksi) . "</p>";
  }
}
?>
