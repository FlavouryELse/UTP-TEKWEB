<?php
include '../config.php';

// Mengambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kat  = $_POST['kategori'];
    $hrg  = $_POST['harga'];
    $stk  = $_POST['stok'];
    $desc = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    if ($gambar != "") {
        // Jika ada gambar baru, upload ke folder img 
        move_uploaded_file($tmp_name, "../img/" . $gambar);
        $sql = "UPDATE products SET nama_produk='$nama', kategori='$kat', harga='$hrg', stok='$stk', deskripsi='$desc', gambar='$gambar' WHERE id=$id";
    } else {
        // Jika tidak ada gambar baru, tetap gunakan gambar lama
        $sql = "UPDATE products SET nama_produk='$nama', kategori='$kat', harga='$hrg', stok='$stk', deskripsi='$desc' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: product.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Maroon Flora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white p-3">
                    <h5 class="mb-0">Edit Data Tanaman</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Tanaman</label>
                            <input type="text" name="nama" class="form-control" value="<?= $data['nama_produk']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="kategori" class="form-control">
                                <option value="Bonsai" <?= ($data['kategori'] == 'Bonsai') ? 'selected' : ''; ?>>Bonsai</option>
                                <option value="Anggrek" <?= ($data['kategori'] == 'Anggrek') ? 'selected' : ''; ?>>Anggrek</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Stok</label>
                                <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"><?= $data['deskripsi']; ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Produk</label>
                            <div class="mb-2">
                                <small class="text-muted">Gambar saat ini: <strong><?= $data['gambar']; ?></strong></small>
                            </div>
                            <input type="file" name="gambar" class="form-control">
                            <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="update" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                            <a href="product.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>