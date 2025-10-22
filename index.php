<?php
// Pastikan Anda sudah memiliki file koneksi.php
include "koneksi.php";

// Logika PHP untuk mengambil data
$query_mysql = mysqli_query($koneksi, "SELECT * FROM user") or die(mysqli_error($koneksi));
$nomor = 1;

// Logika PHP untuk menampilkan pesan status (tetap dipertahankan)
$status_message = "";
if (isset($_GET['pesan'])) {
  $pesan = $_GET['pesan'];
  if ($pesan == "input") {
    $status_message = "Data berhasil di input.";
  } else if ($pesan == "update") {
    $status_message = "Data berhasil di update.";
  } else if ($pesan == "hapus") {
    $status_message = "Data berhasil di hapus.";
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Membuat CRUD Dengan PHP Dan MySQL Menampilkan data dari database</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

  <div class="judul">
    <h1>Membuat CRUD Dengan PHP Dan MySQL</h1>
    <h2>Menampilkan data dari database</h2>
  </div>

  <nav class="menu">
    <div class="container">
      <ul>
        <li><a href="index.php">Home</a></li>

        <li>
          <a href="#">Data Master</a>
          <ul>
            <li><a href="data_user.php">Data User</a></li>
            <li><a href="data_barang.php">Data Barang</a></li>
            <li><a href="data_customer.php">Data Customer</a></li>
            <li><a href="data_supplier.php">Data Supplier</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Data Transaksi</a>
          <ul>
            <li><a href="transaksi_pembelian.php">Transaksi Pembelian</a></li>
            <li><a href="transaksi_penjualan.php">Transaksi Penjualan</a></li>
          </ul>
        </li>

        <li>
          <a href="#">Laporan</a>
          <ul>
            <li><a href="laporan_barang.php">Laporan Data Barang</a></li>
            <li><a href="laporan_customer.php">Laporan Data Customer</a></li>
            <li><a href="laporan_supplier.php">Laporan Data Supplier</a></li>
            <li><a href="laporan_pembelian.php">Laporan Transaksi Pembelian</a></li>
            <li><a href="laporan_penjualan.php">Laporan Transaksi Penjualan</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>

  <div class="container">

    <?php if (!empty($status_message)): ?>
      <p class="mt-8"><?php echo $status_message; ?></p>
    <?php endif; ?>

    <a class="tombol" href="input.php">+ Tambah Data Baru</a>

    <h3>Data user</h3>

    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Alamat</th>
          <th>Pekerjaan</th>
          <th>Opsi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Loop data dari database
        while ($data = mysqli_fetch_array($query_mysql)) {
          ?>
          <tr>
            <td><?php echo $nomor++; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['pekerjaan']; ?></td>
            <td>
              <a class="edit" href="edit.php?id=<?php echo $data['id']; ?>">Edit</a> |
              <a class="hapus" href="hapus.php?id=<?php echo $data['id']; ?>">Hapus</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

  </div>

</body>

</html>