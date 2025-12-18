<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Produk</h2>
        <form action="<?= base_url('index.php/produk/update/'.$produk['id']) ?>" method="post">
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="<?= $produk['nama_produk'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" value="<?= $produk['harga'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control"><?= $produk['deskripsi'] ?></textarea>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="<?= base_url('index.php/produk') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>