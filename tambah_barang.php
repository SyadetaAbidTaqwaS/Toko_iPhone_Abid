<?php include 'nav.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah iPhone — Toko Abid</title>
</head>
<body>

<div class="container" style="padding-top:40px; padding-bottom:60px; max-width:600px;">

    <div style="margin-bottom:28px;">
        <a href="index.php" style="color:var(--muted); text-decoration:none; font-size:0.82rem; letter-spacing:0.05em;">
            ← Kembali ke Katalog
        </a>
        <h2 style="font-family:'Playfair Display',serif; font-size:1.8rem; margin-top:12px;">Tambah iPhone</h2>
        <p style="color:var(--muted); font-size:0.85rem; margin-top:4px;">Tambahkan produk baru ke katalog</p>
    </div>

    <div class="card">
        <div class="card-header">Detail Produk</div>
        <div class="card-body">
            <form method="post" action="proses_tambah_barang.php">

                <div class="mb-3">
                    <label class="form-label">Nama iPhone</label>
                    <input type="text" name="barang" class="form-control" placeholder="Contoh: iPhone 16 Pro Max" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Supplier</label>
                    <input type="text" name="supplier" class="form-control" placeholder="Contoh: iBox, Digimap" required>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;" class="mb-3">
                    <div>
                        <label class="form-label">Tahun Produksi</label>
                        <input type="number" name="tahun_produksi" class="form-control" placeholder="2024" required>
                    </div>
                    <div>
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" placeholder="0" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" placeholder="15000000" required>
                </div>

                <div style="display:flex; gap:10px; margin-top:8px;">
                    <a href="index.php" class="btn btn-secondary" style="flex:1; justify-content:center;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="flex:2; justify-content:center;">Simpan Produk</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
