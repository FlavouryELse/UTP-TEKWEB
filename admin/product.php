<?php include '../config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Kelola Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">Manajemen Produk Maroon Flora</h2>
        <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Koleksi (Bonsai/Anggrek)</a>
        
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM products");
                while($row = mysqli_fetch_assoc($query)) :
                ?>
                <tr>
                    <td><?= $row['nama_produk']; ?></td>
                    <td><?= $row['kategori']; ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><?= $row['stok']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="../index.php" class="btn btn-secondary mt-3">Lihat Katalog Utama</a>
    </div>
</div>
</body>
</html>