<?php
include 'koneksi_db.php';

$query = "
SELECT Pesanan.ID AS Pesanan_ID, Pelanggan.Nama, Pesanan.Tanggal_Pesanan, Pesanan.Total_Harga
FROM Pesanan
JOIN Pelanggan ON Pesanan.Pelanggan_ID = Pelanggan.ID
ORDER BY Pesanan.Tanggal_Pesanan DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi — Toko Abid</title>
</head>
<body>
<?php include 'nav.php'; ?>

<div class="container" style="padding-top:40px; padding-bottom:60px;">

    <div style="margin-bottom:32px; display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:16px;">
        <div>
            <p style="font-size:0.72rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--accent); margin-bottom:6px;">Riwayat</p>
            <h2 style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:600;">Daftar Transaksi</h2>
        </div>
        <a href="transaksi.php" class="btn btn-primary">+ Buat Pesanan</a>
    </div>

    <div class="card">
        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $has_data = false;
                    while($row = $result->fetch_assoc()):
                        $has_data = true;
                    ?>
                    <tr>
                        <td style="color:var(--muted); font-size:0.8rem;">#<?= str_pad($row['Pesanan_ID'], 4, '0', STR_PAD_LEFT) ?></td>
                        <td style="font-weight:500;"><?= htmlspecialchars($row['Nama']) ?></td>
                        <td style="color:var(--muted);">
                            <?= date('d M Y', strtotime($row['Tanggal_Pesanan'])) ?>
                        </td>
                        <td style="color:var(--accent); font-weight:600;">
                            Rp<?= number_format($row['Total_Harga']) ?>
                        </td>
                        <td>
                            <span style="
                                display:inline-block; padding:3px 10px; border-radius:20px;
                                font-size:0.72rem; font-weight:500;
                                background: rgba(76,175,125,0.12);
                                color: var(--success);
                                border: 1px solid rgba(76,175,125,0.3);
                            ">Selesai</span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if (!$has_data): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:48px; color:var(--muted);">
                            Belum ada transaksi
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
