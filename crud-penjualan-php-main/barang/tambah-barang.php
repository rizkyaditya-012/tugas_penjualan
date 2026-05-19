<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <h3>Form Tambah Barang</h3>
    </header>
    <form action="proses-tambah-barang.php" method="post">
        <fieldset>
            <p>
                <label for="kode">Kode Barang:</label>
                <input type="text" name="kode_brg" placeholder="kode" />
            </p>
            <p>
                <label for="nama barang">Nama Barang:</label>
                <input type="text" name="nama_brg" placeholder="nama" />
            </p>
            <p>
                <label for="merk">Merk Barang:</label>
                <input type="text" name="merk" placeholder="merk" />
            </p>
            <p>
                <label for="harga">Harga Barang:</label>
                <input type="number" name="harga" placeholder="harga" />
            </p>
            <p>
                <label for="jumlah">Jumlah Barang:</label>
                <input type="number" name="jumlah" placeholder="jumlah" />
            </p>
            <p>
                <input type="submit" value="Tambah" name="tambah">
            </p>
        </fieldset>
    </form>
</body>
</html>