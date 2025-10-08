<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Kamar Hotel</title>
  <style>
    body {font-family: Arial; background: #f5f6fa; margin: 40px;}
    form {background: #fff; padding: 20px; border-radius: 10px; width: 400px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
    input, button {width: 100%; padding: 10px; margin: 8px 0;}
    button {background: #3498db; color: white; border: none; border-radius: 5px;}
  </style>
</head>
<body>
  <h2 align="center">Tambah Kamar Hotel</h2>
  <form method="POST">
    <label>Nomor Kamar:</label>
    <input type="number" name="nomor_kamar" required>

    <label>Nama Tamu:</label>
    <input type="text" name="nama_tamu" required>

    <label>Tanggal Checkin:</label>
    <input type="date" name="tanggal_checkin" required>

    <label>Tanggal Checkout:</label>
    <input type="date" name="tanggal_checkout">

    <label>Harga:</label>
    <input type="text" name="harga" required>

    <button type="submit" name="simpan">Simpan</button>
  </form>

<?php
if (isset($_POST['simpan'])) {
  $nomor = $_POST['nomor_kamar'];
  $nama = $_POST['nama_tamu'];
  $checkin = $_POST['tanggal_checkin'];
  $checkout = $_POST['tanggal_checkout'];
  $harga = $_POST['harga'];

  $sql = mysqli_query($koneksi, "INSERT INTO kamar (nomor_kamar, nama_tamu, tanggal_checkin, tanggal_checkout, harga)
                                VALUES ('$nomor', '$nama', '$checkin', '$checkout', '$harga')");
  if ($sql) {
    echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
  } else {
    echo "<p style='color:red;'>Gagal menyimpan data: " . mysqli_error($koneksi) . "</p>";
  }
}
?>
</body>
</html>
