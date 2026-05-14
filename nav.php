<!-- Global CSS Variables & Reset (injected once via nav) -->
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --bg: #0a0a0a;
    --surface: #111111;
    --surface2: #161616;
    --border: #2a2a2a;
    --text: #f0f0f0;
    --muted: #888;
    --accent: #c8a96e;
    --accent-light: #e2c990;
    --danger: #e05555;
    --success: #4caf7d;
    --warning: #e0a840;
    --info: #5b9bd5;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
}

/* Utility */
.container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

/* Cards */
.card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
}
.card-header {
    padding: 18px 28px;
    border-bottom: 1px solid var(--border);
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--accent);
    letter-spacing: 0.02em;
    position: relative;
}
.card-header::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, var(--accent), transparent);
    opacity: 0.4;
}
.card-body { padding: 32px 28px; }

/* Form controls */
.form-label {
    display: block;
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 7px;
}
.form-control, .form-select {
    width: 100%;
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    border-radius: 8px !important;
    padding: 12px 14px !important;
    color: var(--text) !important;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    appearance: auto;
}
.form-control:focus, .form-select:focus {
    border-color: var(--accent) !important;
    box-shadow: 0 0 0 3px rgba(200,169,110,0.1) !important;
    background: #1e1e1e !important;
}
.form-control::placeholder { color: #444; }
.form-control option, .form-select option { background: #1a1a1a; color: var(--text); }

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 7px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.2s;
    text-decoration: none;
    white-space: nowrap;
}
.btn-primary { background: var(--accent); color: #0a0a0a; border-color: var(--accent); }
.btn-primary:hover { background: var(--accent-light); color: #0a0a0a; }
.btn-success { background: var(--success); color: #0a0a0a; border-color: var(--success); }
.btn-success:hover { opacity: 0.85; }
.btn-danger { background: transparent; color: var(--danger); border-color: var(--danger); }
.btn-danger:hover { background: var(--danger); color: #fff; }
.btn-warning { background: transparent; color: var(--warning); border-color: var(--warning); }
.btn-warning:hover { background: var(--warning); color: #0a0a0a; }
.btn-secondary { background: transparent; color: var(--muted); border-color: var(--border); }
.btn-secondary:hover { border-color: var(--text); color: var(--text); }
.btn-sm { padding: 5px 12px; font-size: 0.78rem; }
.btn-w100, .w-100 { width: 100%; justify-content: center; }

/* Tables */
.table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
.table th {
    padding: 13px 16px;
    text-align: left;
    font-size: 0.7rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
    font-weight: 500;
}
.table td {
    padding: 14px 16px;
    border-bottom: 1px solid #1a1a1a;
    color: var(--text);
}
.table tbody tr:hover { background: #161616; }
.table tbody tr:last-child td { border-bottom: none; }

/* Badge */
.badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 500;
    letter-spacing: 0.05em;
}
.badge-accent { background: rgba(200,169,110,0.15); color: var(--accent); border: 1px solid rgba(200,169,110,0.3); }

/* Alert */
.alert-info { background: rgba(91,155,213,0.1); border: 1px solid rgba(91,155,213,0.3); color: #5b9bd5; border-radius: 8px; padding: 12px 16px; font-size: 0.88rem; margin-bottom: 20px; }
.alert-success { background: rgba(76,175,125,0.1); border: 1px solid rgba(76,175,125,0.3); color: var(--success); border-radius: 8px; padding: 12px 16px; font-size: 0.88rem; margin-bottom: 20px; }

/* Pagination */
.pagination { display: flex; gap: 4px; list-style: none; justify-content: center; padding: 0; }
.page-link { display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 7px; font-size: 0.82rem; color: var(--muted); background: transparent; border: 1px solid var(--border); text-decoration: none; transition: all 0.2s; }
.page-link:hover { border-color: var(--accent); color: var(--accent); }
.page-item.active .page-link { background: var(--accent); color: #0a0a0a; border-color: var(--accent); font-weight: 600; }

/* Misc */
.mb-3 { margin-bottom: 16px; }
.mb-4 { margin-bottom: 24px; }
.mt-4 { margin-top: 24px; }
.mt-3 { margin-top: 16px; }
.text-end { text-align: right; }
.row { display: flex; gap: 12px; flex-wrap: wrap; }
.col-md-5 { flex: 0 0 calc(41.66% - 6px); min-width: 160px; }
.col-md-3 { flex: 0 0 calc(25% - 6px); min-width: 120px; }
.col-md-2 { flex: 0 0 calc(16.66% - 6px); min-width: 100px; }
.g-3 { gap: 12px; }

@media (max-width: 768px) {
    .col-md-5, .col-md-3, .col-md-2 { flex: 1 1 100%; }
    .card-body { padding: 20px 16px; }
    .table { font-size: 0.8rem; }
    .table th, .table td { padding: 10px 10px; }
}
</style>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<nav style="
    background: rgba(10,10,10,0.95);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid #1e1e1e;
    position: sticky; top: 0; z-index: 100;
">
    <div class="container" style="display:flex; align-items:center; justify-content:space-between; height:60px;">

        <a href="index.php" style="
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: 0.02em;
            display: flex; align-items: center; gap: 10px;
        ">
            <svg width="22" height="22" viewBox="0 0 52 52" fill="none">
                <path d="M26 5C22 5 19 8 19 8C19 8 21 4 26 4C31 4 33 8 33 8C33 8 30 5 26 5Z" fill="#c8a96e"/>
                <path d="M18 10C13 10 9 15 9 22C9 33 17 46 22 46C24.5 46 25 45 26 45C27 45 27.5 46 30 46C35 46 43 33 43 22C43 15 39 10 34 10C31.5 10 29.5 12 26 12C22.5 12 20.5 10 18 10Z" fill="#c8a96e" fill-opacity="0.18" stroke="#c8a96e" stroke-width="1.2"/>
            </svg>
            Toko iPhone Abid
        </a>

        <!-- Hamburger for mobile -->
        <button id="nav-toggle" style="
            display: none;
            background: none; border: 1px solid var(--border);
            border-radius: 6px; padding: 6px 10px; cursor: pointer; color: var(--text);
        ">☰</button>

        <ul id="nav-links" style="
            display: flex; gap: 4px; list-style: none;
            align-items: center; padding: 0;
        ">
            <?php
            $current = basename($_SERVER['PHP_SELF']);
            $links = [
                'index.php'          => 'Katalog',
                'tambah_barang.php'  => 'Tambah iPhone',
                'transaksi.php'      => 'Pesanan',
                'lihat_transaksi.php'=> 'Transaksi',
                'tambah_pelanggan.php'=> 'Pelanggan',
            ];
            foreach ($links as $href => $label):
                $active = ($current === $href) ? 'color:var(--accent);' : 'color:var(--muted);';
            ?>
            <li>
                <a href="<?= $href ?>" style="
                    <?= $active ?>
                    text-decoration: none;
                    font-size: 0.85rem;
                    font-weight: 500;
                    padding: 7px 14px;
                    border-radius: 7px;
                    transition: all 0.2s;
                    display: block;
                " onmouseover="this.style.background='#1a1a1a';this.style.color='#f0f0f0'"
                   onmouseout="this.style.background='transparent';this.style.color='<?= ($current===$href)?'var(--accent)':'var(--muted)' ?>'"
                ><?= $label ?></a>
            </li>
            <?php endforeach; ?>
            <li>
                <a href="logout.php" style="
                    color: var(--danger);
                    text-decoration: none;
                    font-size: 0.85rem;
                    font-weight: 500;
                    padding: 7px 14px;
                    border-radius: 7px;
                    border: 1px solid var(--danger);
                    margin-left: 8px;
                    transition: all 0.2s;
                    display: block;
                " onmouseover="this.style.background='var(--danger)';this.style.color='#fff'"
                   onmouseout="this.style.background='transparent';this.style.color='var(--danger)'"
                >Logout</a>
            </li>
        </ul>
    </div>
</nav>

<script>
const toggle = document.getElementById('nav-toggle');
const navLinks = document.getElementById('nav-links');
if (window.innerWidth <= 768) {
    toggle.style.display = 'block';
    navLinks.style.display = 'none';
    navLinks.style.cssText = 'display:none; flex-direction:column; position:absolute; top:60px; left:0; right:0; background:#111; padding:12px 16px; border-bottom:1px solid #2a2a2a; gap:4px; z-index:99;';
}
toggle.addEventListener('click', () => {
    navLinks.style.display = navLinks.style.display === 'none' ? 'flex' : 'none';
});
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        toggle.style.display = 'none';
        navLinks.style.cssText = 'display:flex; gap:4px; list-style:none; align-items:center; padding:0;';
    } else {
        toggle.style.display = 'block';
    }
});
</script>
