<?php
include("../koneksi.php");

$sql = "SELECT * FROM brg";
$result = mysqli_query($db, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Transaksi</title>
</head>
<body>
    <header>
        <h3>Form Tambah Transaksi</h3>
    </header>
    <form action="proses-tambah-transaksi.php" method="post">
        <fieldset>
            <p>
                <label for="kode_transaksi">Kode Transaksi: </label>
                <input type="text" name="kode_transaksi"/>
            </p>
            <p>
                <label for="kode_brg">Kode Barang: </label>
                <select name="kode_brg" id="kode_brg">
                    <option value="" disabled selected> --- Pilih Barang ---</option>
                    <?php
                    while($barang =mysqli_fetch_array($result)){
                        echo "<option value=".$barang['kode_brg']
                        ." data-nama =".$barang['nama_brg']
                        ." data-hrg =".$barang['harga'].">"
                        .$barang['kode_brg']." - " .$barang['nama_brg']
                        ."</option>";
                    }
                    ?>
                </select>
            </p>
            <p>
                <label for="nama_brg">Nama Barang: </label>
                <input type="text" name="nama_brg" id="nama_brg" readonly />
            </p>
            <p>
                <label for="harga">Harga Barang: </label>
                <input type="number" name="harga" id="harga" readonly />
            </p>
            <p>
                <label for="jumlah">Jumlah Pembelian: </label>
                <input type="number" name="jumlah" id="jumlah" placeholder="Jumlah Pembelian" />
            </p>
            <p>
                <label for="total_bayar">Total Bayar: </label>
                <input type="number" name="total_bayar" id="total_bayar" readonly />
            </p>
            <p>
                <label for="tanggal">Tanggal: </label>
                <input type="date" name="tanggal" placeholder="Tanggal" />
            </p>
            <p>
                <input type="submit" value="Tambah" name="tambah" />
            </p>
        </fieldset>
    </form>
</body>
<script>
    document.querySelector('select').addEventListener('change', function(){
        const selectedOpt = this.options[this.selectedIndex];
        document.getElementById('nama_brg').value = selectedOpt.dataset.nama;
        document.getElementById('harga').value = selectedOpt.dataset.hrg;

    })
    document.querySelector('input[name="jumlah"]').addEventListener('change', function(){
        const harga = document.getElementById('harga').value;
        const jumlah = this.value;
        const total_bayar = harga * jumlah;
        document.querySelector('input[name="total_bayar"]').value = total_bayar;

    })
</script>
</html>