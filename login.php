<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko iPhone Abid — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0a0a;
            --surface: #111111;
            --border: #2a2a2a;
            --text: #f0f0f0;
            --muted: #888;
            --accent: #c8a96e;
            --accent-light: #e2c990;
            --danger: #e05555;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Ambient background */
        body::before {
            content: '';
            position: fixed;
            top: -30%;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(200,169,110,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .login-wrap {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            animation: fadeUp 0.7s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand {
            text-align: center;
            margin-bottom: 48px;
        }

        .brand-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon svg {
            width: 100%;
            height: 100%;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            color: var(--text);
        }

        .brand p {
            margin-top: 6px;
            font-size: 0.8rem;
            color: var(--muted);
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 40px 36px;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
        }

        .alert {
            background: rgba(200,169,110,0.08);
            border: 1px solid rgba(200,169,110,0.25);
            color: var(--accent-light);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.85rem;
            margin-bottom: 24px;
        }

        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            background: #1a1a1a;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 13px 16px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200,169,110,0.1);
        }

        .field input::placeholder { color: #444; }

        .btn-login {
            width: 100%;
            margin-top: 8px;
            padding: 14px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            border: none;
            border-radius: 8px;
            color: #0a0a0a;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn-login:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .footer-note {
            text-align: center;
            margin-top: 28px;
            font-size: 0.75rem;
            color: #444;
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="brand">
            <div class="brand-icon">
                <!-- Apple-style logo SVG -->
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="26" cy="26" r="25" stroke="#c8a96e" stroke-width="1"/>
                    <path d="M26 10C23 10 20.5 12 20.5 12C20.5 12 22 8 26 8C30 8 31.5 12 31.5 12C31.5 12 29 10 26 10Z" fill="#c8a96e"/>
                    <path d="M19 14C15 14 12 18 12 23C12 31 18 42 22 42C24 42 24.5 41 26 41C27.5 41 28 42 30 42C34 42 40 31 40 23C40 18 37 14 33 14C31 14 29.5 15.5 26 15.5C22.5 15.5 21 14 19 14Z" fill="#c8a96e" fill-opacity="0.15" stroke="#c8a96e" stroke-width="1"/>
                </svg>
            </div>
            <h1>Toko iPhone Abid</h1>
            <p>Premium Apple Store</p>
        </div>

        <div class="card">
            <?php if (isset($_GET['message'])): ?>
                <div class="alert"><?= htmlspecialchars($_GET['message']) ?></div>
            <?php endif; ?>

            <form method="post" action="proses_login.php">
                <div class="field">
                    <label>Nama Pengguna</label>
                    <input type="text" name="username" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="field">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>
        </div>

        <p class="footer-note">© 2026 Toko iPhone Abid. All rights reserved.</p>
    </div>
</body>
</html>
