<?php
include '../koneksi.php';

if (isset($_POST['tambah'])) {
    $kode_brg = $_POST['kode_brg'];
    $nama_brg = $_POST['nama_brg'];
    $merk     = $_POST['merk'];
    $harga    = $_POST['harga'];
    $jumlah   = $_POST['jumlah'];

    $sql = "INSERT INTO brg (kode_brg, nama_brg, merk, harga, jumlah)
            VALUES ('$kode_brg', '$nama_brg', '$merk', '$harga', '$jumlah')";

    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: data-barang.php?status=sukses');
    } else {
        header('Location: data-barang.php?status=gagal');
    }
} else {
    die("Akses dilarang");
}
?>
