<?php include 'nav.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan — Toko Abid</title>
</head>
<body>

<div class="container" style="padding-top:40px; padding-bottom:60px; max-width:600px;">

    <div style="margin-bottom:28px;">
        <a href="index.php" style="color:var(--muted); text-decoration:none; font-size:0.82rem; letter-spacing:0.05em;">
            ← Kembali ke Katalog
        </a>
        <h2 style="font-family:'Playfair Display',serif; font-size:1.8rem; margin-top:12px;">Tambah Pelanggan</h2>
        <p style="color:var(--muted); font-size:0.85rem; margin-top:4px;">Daftarkan pelanggan baru</p>
    </div>

    <div class="card">
        <div class="card-header">Data Pelanggan</div>
        <div class="card-body">
            <form action="proses_tambah_pelanggan.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama pelanggan" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" placeholder="Alamat lengkap"
                        style="resize:vertical; min-height:90px;"></textarea>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;" class="mb-3">
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
                    </div>
                    <div>
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control" placeholder="08xx-xxxx-xxxx">
                    </div>
                </div>

                <div style="display:flex; gap:10px; margin-top:8px;">
                    <a href="index.php" class="btn btn-secondary" style="flex:1; justify-content:center;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="flex:2; justify-content:center;">Simpan Pelanggan</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
