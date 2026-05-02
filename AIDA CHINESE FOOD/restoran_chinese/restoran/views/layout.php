<?php
function layout_header(string $title, ?string $backUrl = null): void {
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title) ?> — AIDA Chinese Food</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg:        #0f0c1f;
      --surface:   #1a1630;
      --surface2:  #221e3a;
      --border:    rgba(255,150,200,.12);
      --accent:    #ff69b4;
      --accent2:   #4a90e2;
      --accent3:   #e84393;
      --blue:      #5dade2;
      --gold:      #f5c842;
      --text:      #f0e6f0;
      --muted:     #9b8aaa;
      --success:   #5dbd7a;
      --danger:    #e05252;
      --radius:    14px;
      --shadow:    0 8px 40px rgba(0,0,0,.6);
      --gradient:  linear-gradient(135deg, #ff69b4, #4a90e2);
      --gradient-dark: linear-gradient(135deg, #e84393, #3a6bc0);
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Outfit', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      line-height: 1.6;
    }

    /* ── Background atmosphere ────────────────────── */
    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 0; pointer-events: none;
      background:
        radial-gradient(ellipse 70% 55% at 5%  0%,  rgba(74,144,226,.12)  0%, transparent 60%),
        radial-gradient(ellipse 55% 45% at 95% 100%, rgba(255,105,180,.09) 0%, transparent 55%);
    }

    /* Subtle pattern texture */
    body::after {
      content: '';
      position: fixed; inset: 0; z-index: 0; pointer-events: none;
      opacity: .03;
      background-image: repeating-linear-gradient(
        45deg,
        rgba(255,105,180,1) 0px, rgba(255,105,180,1) 1px,
        transparent 1px, transparent 12px
      ),
      repeating-linear-gradient(
        -45deg,
        rgba(74,144,226,1) 0px, rgba(74,144,226,1) 1px,
        transparent 1px, transparent 12px
      );
    }

    /* ── Navbar ─────────────────────────────────────── */
    .navbar {
      position: sticky; top: 0; z-index: 100;
      background: rgba(15,12,31,.88);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--border);
      padding: 0 2rem;
      display: flex; align-items: center; gap: 1rem;
      height: 66px;
    }
    .navbar-brand {
    font-family: 'League Spartan', sans-serif;
    font-weight: 700;
    font-size: 1.25rem;
    color: #f5e6b8;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: .55rem;
    letter-spacing: .02em;
}
    .brand-icon {
      width: 34px; height: 34px; border-radius: 8px;
      background: var(--gradient);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem; flex-shrink: 0;
    }
    .navbar-title {
      font-family: 'Outfit', sans-serif;
      font-weight: 400; font-size: .88rem;
      color: var(--muted); margin-left: auto;
      letter-spacing: .02em;
    }

    /* ── Back button ─────────────────────────────────── */
    .btn-back {
      display: inline-flex; align-items: center; gap: .4rem;
      padding: .38rem .9rem;
      border: 1px solid var(--border);
      border-radius: 99px; font-size: .82rem;
      color: var(--muted); text-decoration: none;
      transition: color .2s, border-color .2s, background .2s;
    }
    .btn-back:hover { color: var(--text); border-color: rgba(255,105,180,.3); background: rgba(255,105,180,.08); }

    /* ── Main wrapper ────────────────────────────────── */
    .main {
      position: relative; z-index: 1;
      max-width: 1140px; margin: 0 auto;
      padding: 2.5rem 1.5rem 5rem;
    }

    /* ── Page heading ────────────────────────────────── */
    .page-heading { margin-bottom: 2rem; }
    .page-heading h1 {
    font-family: 'League Spartan', sans-serif;
    font-weight: 700;
    font-size: clamp(1.8rem, 3.5vw, 2.5rem);
    letter-spacing: -.01em;
    line-height: 1.2;
    color: #f5e6b8;
}
    .page-heading p { color: var(--muted); margin-top: .45rem; font-size: .92rem; }
    .accent-line {
    color: #f5e6b8;
}

    /* ── Stats row ───────────────────────────────────── */
    .stats-row {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
      gap: 1rem; margin-bottom: 2rem;
    }
    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 1.2rem 1.4rem;
      display: flex; flex-direction: column; gap: .3rem;
    }
    .stat-label {
      font-size: .75rem; font-weight: 600;
      text-transform: uppercase; letter-spacing: .08em;
      color: var(--muted);
    }
    .stat-value {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem; font-weight: 700;
      background: var(--gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .stat-sub { font-size: .78rem; color: var(--muted); }

    /* ── Card ────────────────────────────────────────── */
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
    }
    .card-header {
      padding: 1.2rem 1.5rem;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;
    }
    .card-header-title {
      font-family: 'Playfair Display', serif;
      font-weight: 700; font-size: 1rem;
      display: flex; align-items: center; gap: .6rem;
    }
    .badge {
      background: rgba(255,105,180,.15);
      color: var(--accent);
      border: 1px solid rgba(255,105,180,.28);
      border-radius: 99px;
      font-size: .72rem; font-weight: 600;
      font-family: 'Outfit', sans-serif;
      padding: .18rem .65rem;
    }

    /* ── Table ───────────────────────────────────────── */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: .9rem; }
    thead th {
      background: var(--surface2);
      padding: .85rem 1.25rem;
      text-align: left;
      font-family: 'Outfit', sans-serif;
      font-size: .74rem; font-weight: 600;
      letter-spacing: .08em; text-transform: uppercase;
      color: var(--muted);
      border-bottom: 1px solid var(--border);
    }
    tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: rgba(255,105,180,.05); }
    tbody td { padding: .95rem 1.25rem; vertical-align: middle; }
    .td-no { color: var(--muted); font-size: .8rem; width: 44px; }
    .td-actions { text-align: right; white-space: nowrap; }

    /* ── Food icon chip ──────────────────────────────── */
    .food-chip {
      display: inline-flex; align-items: center; gap: .5rem;
    }
    .food-emoji {
      width: 34px; height: 34px; border-radius: 8px;
      background: var(--surface2);
      border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.05rem; flex-shrink: 0;
    }
    .food-name { font-weight: 500; }
    .food-buyer { color: var(--muted); font-size: .83rem; margin-top: .1rem; }

    /* ── Kategori pill ───────────────────────────────── */
    .kategori-pill {
      display: inline-block;
      padding: .22rem .7rem;
      border-radius: 99px;
      font-size: .76rem; font-weight: 600;
      background: rgba(74,144,226,.14);
      color: var(--blue);
      border: 1px solid rgba(74,144,226,.25);
    }

    /* ── Price ───────────────────────────────────────── */
    .price { font-variant-numeric: tabular-nums; }
    .price-total {
      font-weight: 600; color: var(--accent);
    }
    .qty-badge {
      display: inline-block;
      background: rgba(255,255,255,.06);
      border-radius: 6px;
      padding: .1rem .5rem;
      font-size: .82rem; color: var(--muted);
    }

    /* ── Buttons ─────────────────────────────────────── */
    .btn {
      display: inline-flex; align-items: center; gap: .4rem;
      padding: .5rem 1.1rem; border-radius: 99px;
      font-size: .83rem; font-weight: 600;
      cursor: pointer; text-decoration: none;
      border: 1px solid transparent;
      transition: opacity .2s, transform .15s, box-shadow .2s;
      font-family: 'Outfit', sans-serif;
    }
    .btn:active { transform: scale(.97); }
    .btn-primary {
      background: var(--gradient);
      color: white;
      box-shadow: 0 4px 20px rgba(255,105,180,.28);
    }
    .btn-primary:hover { opacity: .88; box-shadow: 0 6px 28px rgba(255,105,180,.38); }
    .btn-edit {
      background: rgba(74,144,226,.12);
      color: var(--blue);
      border-color: rgba(74,144,226,.22);
    }
    .btn-edit:hover { background: rgba(74,144,226,.20); }
    .btn-delete {
      background: rgba(224,82,82,.11);
      color: var(--danger);
      border-color: rgba(224,82,82,.22);
    }
    .btn-delete:hover { background: rgba(224,82,82,.20); }

    /* ── Form ────────────────────────────────────────── */
    .form-card { max-width: 620px; }
    .form-body { padding: 1.75rem 1.5rem; display: flex; flex-direction: column; gap: 0; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
    .form-group { margin-bottom: 1.35rem; }
    .form-label {
      display: block; margin-bottom: .42rem;
      font-size: .75rem; font-weight: 600;
      color: var(--muted); letter-spacing: .07em; text-transform: uppercase;
    }
    .form-control {
      width: 100%;
      padding: .72rem 1rem;
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-family: 'Outfit', sans-serif;
      font-size: .95rem; outline: none;
      transition: border-color .2s, box-shadow .2s;
      appearance: none;
    }
    .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(255,105,180,.13);
    }
    .form-control::placeholder { color: var(--muted); }
    select.form-control {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239b8aaa' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 1rem center;
      padding-right: 2.5rem;
      cursor: pointer;
    }
    .form-hint { font-size: .78rem; color: var(--muted); margin-top: .3rem; }
    .form-footer {
      padding: 1.2rem 1.5rem;
      border-top: 1px solid var(--border);
      display: flex; gap: .75rem; align-items: center;
    }

    /* ── Alert ───────────────────────────────────────── */
    .alert-error {
      background: rgba(224,82,82,.1); border: 1px solid rgba(224,82,82,.25);
      border-radius: 10px; padding: .9rem 1.2rem; margin-bottom: 1.5rem;
      color: var(--danger); font-size: .88rem;
    }
    .alert-error div { margin-bottom: .2rem; }
    .alert-error div:last-child { margin-bottom: 0; }

    /* ── Empty state ─────────────────────────────────── */
    .empty { text-align: center; padding: 4rem 1rem; color: var(--muted); }
    .empty-icon { font-size: 3.5rem; margin-bottom: .75rem; opacity: .5; }
    .empty p { font-size: .92rem; margin-bottom: 1.25rem; }

    /* ── Toast ───────────────────────────────────────── */
    .toast {
      position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 999;
      background: var(--surface);
      border: 1px solid var(--border);
      border-left: 3px solid var(--success);
      border-radius: 10px;
      padding: .85rem 1.25rem;
      font-size: .87rem; font-weight: 500;
      box-shadow: var(--shadow);
      animation: slide-up .35s ease forwards;
    }
    @keyframes slide-up {
      from { opacity:0; transform: translateY(16px); }
      to   { opacity:1; transform: translateY(0); }
    }

    /* ── Modal ───────────────────────────────────────── */
    .modal-overlay {
      display: none; position: fixed; inset: 0; z-index: 200;
      background: rgba(0,0,0,.7); backdrop-filter: blur(5px);
      align-items: center; justify-content: center;
    }
    .modal-overlay.active { display: flex; }
    .modal {
      background: var(--surface);
      border: 1px solid var(--border);
      border-top: 2px solid var(--accent2);
      border-radius: var(--radius);
      padding: 2.25rem 2rem;
      max-width: 380px; width: 90%;
      box-shadow: 0 24px 70px rgba(0,0,0,.65);
      text-align: center;
    }
    .modal-icon { font-size: 2.8rem; margin-bottom: .75rem; }
    .modal h3 {
      font-family: 'Playfair Display', serif;
      font-weight: 700; font-size: 1.2rem; margin-bottom: .5rem;
    }
    .modal p { color: var(--muted); font-size: .9rem; margin-bottom: 1.75rem; }
    .modal-actions { display: flex; gap: .75rem; justify-content: center; }

    /* ── Divider ─────────────────────────────────────── */
    .ornament {
      text-align: center; color: var(--accent); opacity: .4;
      font-size: 1rem; letter-spacing: .5rem;
      margin: .5rem 0;
    }

    /* ── Animations ──────────────────────────────────── */
    .fade-in { animation: fade-in .45s ease both; }
    @keyframes fade-in {
      from { opacity:0; transform:translateY(14px); }
      to   { opacity:1; transform:translateY(0); }
    }

    /* ── Responsive ──────────────────────────────────── */
    @media (max-width: 600px) {
      .form-row { grid-template-columns: 1fr; }
      .stats-row { grid-template-columns: 1fr 1fr; }
      .navbar { padding: 0 1rem; }
      .main { padding: 1.5rem 1rem 3rem; }
    }
  </style>
</head>
<body>
<nav class="navbar">
  <a href="<?= rtrim(str_repeat('../', max(0, substr_count($_SERVER['PHP_SELF'],'/') - 2)), '/') ?>/index.php" class="navbar-brand">
    <span class="brand-icon">🥢</span>
    AIDA CHINESE FOOD
  </a>
  <?php if ($backUrl): ?>
  <a href="<?= htmlspecialchars($backUrl) ?>" class="btn-back">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 5-7 7 7 7"/></svg>
    Kembali
  </a>
  <?php endif; ?>
  <span class="navbar-title"><?= htmlspecialchars($title) ?></span>
</nav>
<?php
}

function layout_footer(): void { ?>
</body>
</html>
<?php }

function rupiah(float $n): string {
    return 'Rp ' . number_format($n, 0, ',', '.');
}

function food_emoji(string $kategori): string {
    $map = [
        'Dim Sum'     => '🥟',
        'Mie & Bihun' => '🍜',
        'Nasi'        => '🍚',
        'Sup'         => '🍲',
        'Seafood'     => '🦞',
        'Daging'      => '🥩',
        'Minuman'     => '🧋',
        'Dessert'     => '🍮',
    ];
    return $map[$kategori] ?? '🍽️';
}
?>