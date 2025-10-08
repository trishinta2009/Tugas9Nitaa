<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Kamar Hotel</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f6fa;
      margin: 40px;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    table {
      border-collapse: collapse;
      width: 100%;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px 15px;
      text-align: center;
    }
    th {
      background-color: #3498db;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    a {
      text-decoration: none;
      color: #3498db;
    }
    .btn {
      padding: 6px 10px;
      background: #2ecc71;
      color: white;
      border-radius: 5px;
    }
    .btn-hapus {
      background: #e74c3c;
    }
  </style>
</head>
<body>
  <h2>DATA KAMAR HOTEL</h2>
  <a href="tambah.php" class="btn">+ Tambah Data</a><br><br>

  <table border="1">
    <tr>
      <th>No</th>
      <th>Nomor Kamar</th>
      <th>Nama Tamu</th>
      <th>Tanggal Checkin</th>
      <th>Tanggal Checkout</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $data = mysqli_query($koneksi, "SELECT * FROM kamar");
    while ($row = mysqli_fetch_array($data)) {
    ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= $row['nomor_kamar']; ?></td>
      <td><?= $row['nama_tamu']; ?></td>
      <td><?= $row['tanggal_checkin']; ?></td>
      <td><?= $row['tanggal_checkout']; ?></td>
      <td>Rp <?= number_format($row['harga'], 2, ',', '.'); ?></td>
      <td>
        <a href="ubah.php?id=<?= $row['id_kamar']; ?>" class="btn">Ubah</a>
        <a href="hapus.php?id=<?= $row['id_kamar']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
