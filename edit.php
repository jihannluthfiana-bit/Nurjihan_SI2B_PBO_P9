<!DOCTYPE html>
<html>

<head>
  <title>Edit Data Pengguna</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
  <div class="judul">
    <h1>Membuat CRUD Dengan PHP Dan MySQL</h1>
    <h2>Edit Data Pengguna</h2>
  </div>

  <a href="index.php">Lihat Semua Data</a>
  <br />
  <h3>Edit Data</h3>

  <?php
  // 1. Sertakan file koneksi database
  include "koneksi.php";

  // 2. Ambil ID dari parameter URL (misalnya: edit.php?id=1)
  $id = $_GET['id'];

  // 3. Query SQL untuk mengambil data pengguna berdasarkan ID
  // Perbaikan: Query harus lengkap, yaitu "SELECT * FROM user WHERE id='$id'"
  $query_mysql = mysqli_query($koneksi, "SELECT * FROM user WHERE id='$id'") or die(mysqli_error($koneksi));

  // 4. Lakukan looping untuk menampilkan data (meskipun hanya 1 data)
  while ($data = mysqli_fetch_array($query_mysql)) {
    ?>

    <form action="update.php" method="post">
      <table>
        <tr>
          <td>Nama</td>
          <td>
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <input type="text" name="nama" value="<?php echo $data['nama']; ?>">
          </td>
        </tr>
        <tr>
          <td>Alamat</td>
          <td>
            <input type="text" name="alamat" value="<?php echo $data['alamat']; ?>">
          </td>
        </tr>
        <tr>
          <td>Pekerjaan</td>
          <td>
            <input type="text" name="pekerjaan" value="<?php echo $data['pekerjaan']; ?>">
          </td>
        </tr>
        <tr>
          <td></td>
          <td><input type="submit" value="SIMPAN PERUBAHAN"></td>
        </tr>
      </table>
    </form>
    <?php
  }
  // Jika tidak ada data yang ditemukan, tidak akan menampilkan form
  ?>

</body>

</html>