<?php
session_start();
if (!isset($_SESSION['login_Un51k4'])) {
    header("Location: login.php?message=" . urlencode("Mengakses fitur harus login dulu bro."));
    exit;
}
include 'proses_index.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog iPhone — Toko Abid</title>
</head>
<body>
<?php include 'nav.php'; ?>

<!-- ═══════════════════════════════════════
     HERO SECTION — iPhone Lineup
═══════════════════════════════════════ -->
<section style="
    background: #0a0a0a;
    padding: 64px 24px 0;
    overflow: hidden;
    position: relative;
    border-bottom: 1px solid #1e1e1e;
">
    <!-- Ambient glow -->
    <div style="
        position: absolute; top: -80px; left: 50%; transform: translateX(-50%);
        width: 700px; height: 400px;
        background: radial-gradient(ellipse, rgba(200,169,110,0.07) 0%, transparent 70%);
        pointer-events: none;
    "></div>

    <!-- Text -->
    <p style="font-size:11px; letter-spacing:.18em; text-transform:uppercase; color:#c8a96e; text-align:center; margin-bottom:12px;">Koleksi Premium</p>
    <h1 style="font-family:'Playfair Display',serif; font-size:clamp(24px,4vw,38px); font-weight:600; color:#f0f0f0; text-align:center; line-height:1.2; margin-bottom:10px;">
        Temukan iPhone <span style="color:#c8a96e;">Impianmu</span>
    </h1>
    <p style="font-size:13px; color:#555; text-align:center; letter-spacing:.05em; margin-bottom:52px;">
        Dari seri klasik hingga flagship terbaru — tersedia di Toko Abid
    </p>

    <!-- Phone lineup -->
    <div style="display:flex; align-items:flex-end; justify-content:center; gap:0; margin:0 -24px; position:relative;">

        <!-- iPhone 15 — kiri jauh -->
        <div class="phone-hero" style="transform:rotate(-8deg) translateY(30px) translateX(20px); z-index:1; opacity:.65; display:flex; flex-direction:column; align-items:center;">
            <div style="width:68px; height:132px; border-radius:24px; background:linear-gradient(160deg,#252525,#111); border:1.5px solid #2a2a2a; position:relative; overflow:hidden; box-shadow:0 30px 60px rgba(0,0,0,.8);">
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%); width:26px; height:7px; background:#0a0a0a; border-radius:0 0 12px 12px; z-index:3;"></div>
                <div style="width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:10px; background:linear-gradient(140deg,#1a1a1a,#0d0d0d);">
                    <svg width="18" height="22" viewBox="0 0 20 24" fill="none" style="margin-bottom:4px;"><path d="M16.5 12.8c0-3.2 2.6-4.7 2.7-4.8-1.5-2.1-3.8-2.4-4.6-2.4-2-.2-3.9 1.2-4.9 1.2-1 0-2.6-1.1-4.2-1.1-2.2 0-4.2 1.3-5.3 3.2-2.3 3.9-.6 9.7 1.6 12.9 1.1 1.5 2.4 3.3 4 3.2 1.6-.1 2.2-1 4.2-1 2 0 2.5 1 4.2 1 1.7 0 2.9-1.6 4-3.1.9-1.3 1.3-2.3 1.3-2.3s-2.9-1.1-3-4.8zM13.2 3.7c.9-1.1 1.5-2.6 1.3-4.2-1.3.1-2.8.9-3.7 1.9-.8.9-1.5 2.4-1.3 3.8 1.4.1 2.8-.6 3.7-1.5z" fill="#c8a96e" fill-opacity=".55"/></svg>
                    <p style="font-size:8px; color:#c8a96e; letter-spacing:.1em; text-transform:uppercase; font-weight:500; font-family:'DM Sans',sans-serif;">15</p>
                    <p style="font-size:6px; color:#444; margin-top:2px; font-family:'DM Sans',sans-serif;">Dynamic Island</p>
                </div>
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%) skewX(-20deg); width:20%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.025),transparent); pointer-events:none;"></div>
            </div>
            <div style="margin-top:12px; text-align:center; margin-bottom:12px;">
                <p style="font-size:10px; color:#f0f0f0; font-weight:500; font-family:'DM Sans',sans-serif;">iPhone 15</p>
                <p style="font-size:9px; color:#c8a96e; margin-top:2px; font-family:'DM Sans',sans-serif;">Rp13,5 jt</p>
            </div>
        </div>

        <!-- iPhone 16 — kiri tengah -->
        <div class="phone-hero" style="transform:rotate(-4deg) translateY(14px) translateX(10px); z-index:2; opacity:.8; display:flex; flex-direction:column; align-items:center;">
            <div style="width:80px; height:156px; border-radius:26px; background:linear-gradient(160deg,#252525,#111); border:1.5px solid #2a2a2a; position:relative; overflow:hidden; box-shadow:0 36px 70px rgba(0,0,0,.8);">
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%); width:30px; height:8px; background:#0a0a0a; border-radius:0 0 14px 14px; z-index:3;"></div>
                <div style="width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:12px; background:linear-gradient(140deg,#1a1a1a,#0d0d0d);">
                    <svg width="20" height="24" viewBox="0 0 20 24" fill="none" style="margin-bottom:5px;"><path d="M16.5 12.8c0-3.2 2.6-4.7 2.7-4.8-1.5-2.1-3.8-2.4-4.6-2.4-2-.2-3.9 1.2-4.9 1.2-1 0-2.6-1.1-4.2-1.1-2.2 0-4.2 1.3-5.3 3.2-2.3 3.9-.6 9.7 1.6 12.9 1.1 1.5 2.4 3.3 4 3.2 1.6-.1 2.2-1 4.2-1 2 0 2.5 1 4.2 1 1.7 0 2.9-1.6 4-3.1.9-1.3 1.3-2.3 1.3-2.3s-2.9-1.1-3-4.8zM13.2 3.7c.9-1.1 1.5-2.6 1.3-4.2-1.3.1-2.8.9-3.7 1.9-.8.9-1.5 2.4-1.3 3.8 1.4.1 2.8-.6 3.7-1.5z" fill="#c8a96e" fill-opacity=".7"/></svg>
                    <p style="font-size:9px; color:#c8a96e; letter-spacing:.1em; text-transform:uppercase; font-weight:500; font-family:'DM Sans',sans-serif;">16</p>
                    <p style="font-size:7px; color:#444; margin-top:2px; font-family:'DM Sans',sans-serif;">Camera Control</p>
                </div>
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%) skewX(-20deg); width:20%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.025),transparent); pointer-events:none;"></div>
            </div>
            <div style="margin-top:12px; text-align:center; margin-bottom:12px;">
                <p style="font-size:11px; color:#f0f0f0; font-weight:500; font-family:'DM Sans',sans-serif;">iPhone 16</p>
                <p style="font-size:10px; color:#c8a96e; margin-top:2px; font-family:'DM Sans',sans-serif;">Rp15 jt</p>
            </div>
        </div>

        <!-- iPhone 17 Pro Max — HERO CENTER -->
        <div class="phone-hero" style="z-index:5; position:relative; display:flex; flex-direction:column; align-items:center;">
            <div style="
                position:absolute; top:-22px; left:50%; transform:translateX(-50%);
                background:linear-gradient(135deg,#c8a96e,#e2c990);
                border-radius:20px; padding:4px 16px;
                font-size:9px; font-family:'DM Sans',sans-serif; font-weight:700;
                color:#0a0a0a; letter-spacing:.1em; white-space:nowrap; z-index:10;
            ">✦ TERLARIS</div>

            <div style="
                width:110px; height:214px; border-radius:30px;
                background:linear-gradient(160deg,#2a2416,#111);
                border:2px solid #c8a96e;
                position:relative; overflow:hidden;
                box-shadow:0 0 0 1px rgba(200,169,110,0.15), 0 50px 100px rgba(0,0,0,.9), 0 0 40px rgba(200,169,110,0.07);
            ">
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%); width:36px; height:10px; background:#0a0a0a; border-radius:0 0 16px 16px; z-index:3;"></div>
                <div style="width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:14px; background:linear-gradient(150deg,#1e1a12,#0a0805);">
                    <svg width="28" height="34" viewBox="0 0 20 24" fill="none" style="margin-bottom:8px;"><path d="M16.5 12.8c0-3.2 2.6-4.7 2.7-4.8-1.5-2.1-3.8-2.4-4.6-2.4-2-.2-3.9 1.2-4.9 1.2-1 0-2.6-1.1-4.2-1.1-2.2 0-4.2 1.3-5.3 3.2-2.3 3.9-.6 9.7 1.6 12.9 1.1 1.5 2.4 3.3 4 3.2 1.6-.1 2.2-1 4.2-1 2 0 2.5 1 4.2 1 1.7 0 2.9-1.6 4-3.1.9-1.3 1.3-2.3 1.3-2.3s-2.9-1.1-3-4.8zM13.2 3.7c.9-1.1 1.5-2.6 1.3-4.2-1.3.1-2.8.9-3.7 1.9-.8.9-1.5 2.4-1.3 3.8 1.4.1 2.8-.6 3.7-1.5z" fill="#c8a96e"/></svg>
                    <p style="font-size:10px; color:#c8a96e; letter-spacing:.12em; text-transform:uppercase; font-weight:600; font-family:'DM Sans',sans-serif;">17 Pro Max</p>
                    <p style="font-size:7px; color:#7a6030; margin-top:3px; letter-spacing:.06em; font-family:'DM Sans',sans-serif;">Titanium · A19 Pro</p>
                </div>
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%) skewX(-20deg); width:25%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.04),transparent); pointer-events:none;"></div>
                <div style="position:absolute; bottom:0; left:50%; transform:translateX(-50%); width:60%; height:1px; background:linear-gradient(90deg,transparent,rgba(200,169,110,0.6),transparent);"></div>
            </div>
            <div style="margin-top:14px; text-align:center; margin-bottom:12px;">
                <p style="font-size:13px; color:#f0f0f0; font-weight:600; font-family:'DM Sans',sans-serif;">iPhone 17 Pro Max</p>
                <p style="font-size:12px; color:#c8a96e; margin-top:3px; font-weight:500; font-family:'DM Sans',sans-serif;">Rp26 jt</p>
            </div>
        </div>

        <!-- iPhone 17 Pro — kanan tengah -->
        <div class="phone-hero" style="transform:rotate(4deg) translateY(14px) translateX(-10px); z-index:2; opacity:.8; display:flex; flex-direction:column; align-items:center;">
            <div style="width:80px; height:156px; border-radius:26px; background:linear-gradient(160deg,#252525,#111); border:1.5px solid #2a2a2a; position:relative; overflow:hidden; box-shadow:0 36px 70px rgba(0,0,0,.8);">
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%); width:30px; height:8px; background:#0a0a0a; border-radius:0 0 14px 14px; z-index:3;"></div>
                <div style="width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:12px; background:linear-gradient(140deg,#1a1a1a,#0d0d0d);">
                    <svg width="20" height="24" viewBox="0 0 20 24" fill="none" style="margin-bottom:5px;"><path d="M16.5 12.8c0-3.2 2.6-4.7 2.7-4.8-1.5-2.1-3.8-2.4-4.6-2.4-2-.2-3.9 1.2-4.9 1.2-1 0-2.6-1.1-4.2-1.1-2.2 0-4.2 1.3-5.3 3.2-2.3 3.9-.6 9.7 1.6 12.9 1.1 1.5 2.4 3.3 4 3.2 1.6-.1 2.2-1 4.2-1 2 0 2.5 1 4.2 1 1.7 0 2.9-1.6 4-3.1.9-1.3 1.3-2.3 1.3-2.3s-2.9-1.1-3-4.8zM13.2 3.7c.9-1.1 1.5-2.6 1.3-4.2-1.3.1-2.8.9-3.7 1.9-.8.9-1.5 2.4-1.3 3.8 1.4.1 2.8-.6 3.7-1.5z" fill="#c8a96e" fill-opacity=".7"/></svg>
                    <p style="font-size:9px; color:#c8a96e; letter-spacing:.1em; text-transform:uppercase; font-weight:500; font-family:'DM Sans',sans-serif;">17 Pro</p>
                    <p style="font-size:7px; color:#444; margin-top:2px; font-family:'DM Sans',sans-serif;">A19 Pro Chip</p>
                </div>
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%) skewX(-20deg); width:20%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.025),transparent); pointer-events:none;"></div>
            </div>
            <div style="margin-top:12px; text-align:center; margin-bottom:12px;">
                <p style="font-size:11px; color:#f0f0f0; font-weight:500; font-family:'DM Sans',sans-serif;">iPhone 17 Pro</p>
                <p style="font-size:10px; color:#c8a96e; margin-top:2px; font-family:'DM Sans',sans-serif;">Rp22,5 jt</p>
            </div>
        </div>

        <!-- iPhone 17 — kanan jauh -->
        <div class="phone-hero" style="transform:rotate(8deg) translateY(30px) translateX(-20px); z-index:1; opacity:.65; display:flex; flex-direction:column; align-items:center;">
            <div style="width:68px; height:132px; border-radius:24px; background:linear-gradient(160deg,#252525,#111); border:1.5px solid #2a2a2a; position:relative; overflow:hidden; box-shadow:0 30px 60px rgba(0,0,0,.8);">
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%); width:26px; height:7px; background:#0a0a0a; border-radius:0 0 12px 12px; z-index:3;"></div>
                <div style="width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:10px; background:linear-gradient(140deg,#1a1a1a,#0d0d0d);">
                    <svg width="18" height="22" viewBox="0 0 20 24" fill="none" style="margin-bottom:4px;"><path d="M16.5 12.8c0-3.2 2.6-4.7 2.7-4.8-1.5-2.1-3.8-2.4-4.6-2.4-2-.2-3.9 1.2-4.9 1.2-1 0-2.6-1.1-4.2-1.1-2.2 0-4.2 1.3-5.3 3.2-2.3 3.9-.6 9.7 1.6 12.9 1.1 1.5 2.4 3.3 4 3.2 1.6-.1 2.2-1 4.2-1 2 0 2.5 1 4.2 1 1.7 0 2.9-1.6 4-3.1.9-1.3 1.3-2.3 1.3-2.3s-2.9-1.1-3-4.8zM13.2 3.7c.9-1.1 1.5-2.6 1.3-4.2-1.3.1-2.8.9-3.7 1.9-.8.9-1.5 2.4-1.3 3.8 1.4.1 2.8-.6 3.7-1.5z" fill="#c8a96e" fill-opacity=".55"/></svg>
                    <p style="font-size:8px; color:#c8a96e; letter-spacing:.1em; text-transform:uppercase; font-weight:500; font-family:'DM Sans',sans-serif;">17</p>
                    <p style="font-size:6px; color:#444; margin-top:2px; font-family:'DM Sans',sans-serif;">A19 Chip</p>
                </div>
                <div style="position:absolute; top:0; left:50%; transform:translateX(-50%) skewX(-20deg); width:20%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.025),transparent); pointer-events:none;"></div>
            </div>
            <div style="margin-top:12px; text-align:center; margin-bottom:12px;">
                <p style="font-size:10px; color:#f0f0f0; font-weight:500; font-family:'DM Sans',sans-serif;">iPhone 17</p>
                <p style="font-size:9px; color:#c8a96e; margin-top:2px; font-family:'DM Sans',sans-serif;">Rp19 jt</p>
            </div>
        </div>

    </div>

    <!-- Fade bottom -->
    <div style="position:absolute; bottom:0; left:0; right:0; height:48px; background:linear-gradient(transparent,#0a0a0a); pointer-events:none;"></div>
</section>

<!-- ═══════════════════════════════════════
     CATALOG SECTION
═══════════════════════════════════════ -->
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">

    <div style="margin-bottom: 32px; display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:16px;">
        <div>
            <p style="font-size:0.72rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--accent); margin-bottom:6px;">Semua Produk</p>
            <h2 style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:600; color:var(--text);">Katalog iPhone</h2>
        </div>
        <a href="tambah_barang.php" class="btn btn-primary">+ Tambah iPhone</a>
    </div>

    <?php if (isset($_GET['message'])): ?>
        <div class="alert-info"><?= htmlspecialchars($_GET['message']) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body" style="padding: 20px 24px;">
            <form method="get" class="row g-3" style="align-items:flex-end;">
                <div class="col-md-5">
                    <label class="form-label">Cari iPhone</label>
                    <input type="text" name="Nama_Barang" class="form-control" placeholder="Nama model..."
                        value="<?= htmlspecialchars($search_Nama_Barang) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="Tahun_Produksi" class="form-control" placeholder="2024"
                        value="<?= htmlspecialchars($search_tahun) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Cari</button>
                </div>
                <div class="col-md-2">
                    <a href="index.php" class="btn btn-secondary" style="width:100%;justify-content:center;">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Daftar Produk
            <span style="float:right; font-family:'DM Sans',sans-serif; font-size:0.78rem; color:var(--muted); font-weight:400;">
                Total: <?= $total_data ?> item
            </span>
        </div>
        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama iPhone</th>
                        <th>Supplier</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="color:var(--muted); font-size:0.8rem;">#<?= $row['ID'] ?></td>
                        <td style="font-weight:500;"><?= htmlspecialchars($row['Nama_Barang']) ?></td>
                        <td style="color:var(--muted);"><?= htmlspecialchars($row['Supplier']) ?></td>
                        <td><?= $row['Tahun_Produksi'] ?></td>
                        <td style="color:var(--accent); font-weight:500;">Rp<?= number_format($row['Harga']) ?></td>
                        <td>
                            <span style="
                                display:inline-block; padding:3px 10px; border-radius:20px;
                                font-size:0.75rem; font-weight:500;
                                background: <?= $row['stok'] > 5 ? 'rgba(76,175,125,0.12)' : 'rgba(224,85,85,0.12)' ?>;
                                color: <?= $row['stok'] > 5 ? 'var(--success)' : 'var(--danger)' ?>;
                                border: 1px solid <?= $row['stok'] > 5 ? 'rgba(76,175,125,0.3)' : 'rgba(224,85,85,0.3)' ?>;
                            "><?= $row['stok'] ?></span>
                        </td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="form_edit.php?id=<?= $row['ID'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="proses_hapus.php?id=<?= $row['ID'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus <?= htmlspecialchars($row['Nama_Barang']) ?>?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <div style="padding: 20px 24px; border-top: 1px solid var(--border);">
            <nav>
                <ul class="pagination">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $page-1 ?>&Nama_Barang=<?= urlencode($search_Nama_Barang) ?>&Tahun_Produksi=<?= urlencode($search_tahun) ?>">‹</a>
                        </li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&Nama_Barang=<?= urlencode($search_Nama_Barang) ?>&Tahun_Produksi=<?= urlencode($search_tahun) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $page+1 ?>&Nama_Barang=<?= urlencode($search_Nama_Barang) ?>&Tahun_Produksi=<?= urlencode($search_tahun) ?>">›</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>

</div>

<style>
.phone-hero {
    transition: transform .35s cubic-bezier(.34,1.56,.64,1), opacity .3s;
    cursor: default;
}
.phone-hero:hover {
    transform: translateY(-14px) rotate(0deg) scale(1.05) !important;
    opacity: 1 !important;
    z-index: 10 !important;
}
@media (max-width: 600px) {
    .phone-hero:nth-child(1),
    .phone-hero:nth-child(5) { display: none !important; }
    .phone-hero { transform: none !important; opacity: 1 !important; }
}
</style>

</body>
</html>
