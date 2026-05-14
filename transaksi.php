<?php
include 'koneksi_db.php';
include 'nav.php';

$barang_result = $conn->query("SELECT ID, Nama_Barang, Harga, stok FROM barang WHERE stok > 0");
$pelanggan_result = $conn->query("SELECT ID, Nama FROM Pelanggan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan — Toko Abid</title>
</head>
<body>

<div class="container" style="padding-top:40px; padding-bottom:60px; max-width:640px;">

    <div style="margin-bottom:28px;">
        <a href="lihat_transaksi.php" style="color:var(--muted); text-decoration:none; font-size:0.82rem; letter-spacing:0.05em;">
            ← Lihat Semua Transaksi
        </a>
        <h2 style="font-family:'Playfair Display',serif; font-size:1.8rem; margin-top:12px;">Buat Pesanan</h2>
        <p style="color:var(--muted); font-size:0.85rem; margin-top:4px;">Catat transaksi pembelian iPhone</p>
    </div>

    <?php if(isset($_GET['message'])): ?>
        <div class="alert-info"><?= htmlspecialchars($_GET['message']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">Detail Pesanan</div>
        <div class="card-body">
            <form method="post" action="proses_transaksi.php">

                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select class="form-select" name="pelanggan_id" required>
                        <option value="">— Pilih Pelanggan —</option>
                        <?php while ($row = $pelanggan_result->fetch_assoc()): ?>
                            <option value="<?= $row['ID'] ?>"><?= htmlspecialchars($row['Nama']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div style="border: 1px solid var(--border); border-radius:10px; padding:20px; margin-bottom:20px;">
                    <p style="font-size:0.72rem; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); margin-bottom:14px;">Item Pesanan</p>

                    <div class="mb-3">
                        <label class="form-label">Pilih iPhone</label>
                        <select class="form-select" name="barang[1][id]" required>
                            <option value="">— Pilih Model —</option>
                            <?php
                            $barang_list = [];
                            while ($row = $barang_result->fetch_assoc()) {
                                $barang_list[] = $row;
                                echo '<option value="' . $row['ID'] . '">'
                                    . htmlspecialchars($row['Nama_Barang'])
                                    . ' — Rp' . number_format($row['Harga'])
                                    . ' (Stok: ' . $row['stok'] . ')'
                                    . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Jumlah Unit</label>
                        <input type="number" name="barang[1][kuantitas]" class="form-control"
                               placeholder="1" min="1" required>
                    </div>
                </div>

                <div style="display:flex; gap:10px;">
                    <a href="lihat_transaksi.php" class="btn btn-secondary" style="flex:1; justify-content:center;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="flex:2; justify-content:center;">Simpan Pesanan</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
