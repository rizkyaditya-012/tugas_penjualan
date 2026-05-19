<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $kode_brg = $_POST['kode_brg'];
    $nama_brg = $_POST['nama_brg'];
    $merk     = $_POST['merk'];
    $harga    = $_POST['harga'];
    $jumlah   = $_POST['jumlah'];

    $sql = "UPDATE brg SET 
                nama_brg='$nama_brg',
                merk='$merk',
                harga='$harga',
                jumlah='$jumlah'
            WHERE kode_brg='$kode_brg'";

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
