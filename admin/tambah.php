<?php 
include '../config.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kat  = $_POST['kategori'];
    $hrg  = $_POST['harga'];
    $stk  = $_POST['stok'];
    $desc = $_POST['deskripsi'];

    // Logika Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    
    // Tentukan lokasi penyimpanan gambar (pastikan folder '../img/' sudah ada)
    move_uploaded_file($tmp_name, "../img/" . $gambar);

    $sql = "INSERT INTO products (nama_produk, kategori, harga, stok, deskripsi, gambar) 
            VALUES ('$nama', '$kat', '$hrg', '$stk', '$desc', '$gambar')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: product.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container border p-4 shadow-sm" style="max-width: 500px;">
        <h3>Tambah Tanaman Baru</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Tanaman" required>
            <select name="kategori" class="form-control mb-2">
                <option value="Bonsai">Bonsai</option>
                <option value="Anggrek">Anggrek</option>
            </select>
            <input type="number" name="harga" class="form-control mb-2" placeholder="Harga" required>
            <input type="number" name="stok" class="form-control mb-2" placeholder="Stok" required>
            <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi Singkat"></textarea>
            
            <label class="form-label small">Foto Tanaman:</label>
            <input type="file" name="gambar" class="form-control mb-3" required>
            
            <button type="submit" name="submit" class="btn btn-primary w-100">Simpan Ke Database</button>
        </form>
    </div>
</body>
</html>