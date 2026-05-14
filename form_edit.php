<?php
include 'koneksi_db.php';
include 'nav.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM barang WHERE ID=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit iPhone — Toko Abid</title>
</head>
<body>

<div class="container" style="padding-top:40px; padding-bottom:60px; max-width:600px;">

    <div style="margin-bottom:28px;">
        <a href="index.php" style="color:var(--muted); text-decoration:none; font-size:0.82rem; letter-spacing:0.05em;">
            ← Kembali ke Katalog
        </a>
        <h2 style="font-family:'Playfair Display',serif; font-size:1.8rem; margin-top:12px;">Edit iPhone</h2>
        <p style="color:var(--muted); font-size:0.85rem; margin-top:4px;">Perbarui detail produk di bawah ini</p>
    </div>

    <div class="card">
        <div class="card-header">
            <?= htmlspecialchars($row['Nama_Barang']) ?>
            <span class="badge badge-accent" style="float:right; font-family:'DM Sans',sans-serif; font-size:0.72rem;">ID #<?= $row['ID'] ?></span>
        </div>
        <div class="card-body">
            <form method="post" action="proses_edit.php">
                <input type="hidden" name="id" value="<?= $row['ID'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nama iPhone</label>
                    <input type="text" name="barang" class="form-control" value="<?= htmlspecialchars($row['Nama_Barang']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Supplier</label>
                    <input type="text" name="supplier" class="form-control" value="<?= htmlspecialchars($row['Supplier']) ?>" required>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;" class="mb-3">
                    <div>
                        <label class="form-label">Tahun Produksi</label>
                        <input type="number" name="tahun_produksi" class="form-control" value="<?= $row['Tahun_Produksi'] ?>" required>
                    </div>
                    <div>
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?= $row['Harga'] ?>" required>
                </div>

                <div style="display:flex; gap:10px; margin-top:8px;">
                    <a href="index.php" class="btn btn-secondary" style="flex:1; justify-content:center;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="flex:2; justify-content:center;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>
</body>
</html>
