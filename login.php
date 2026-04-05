<?php
session_start();
require 'db.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                header("Location: menu.php");
                exit;
            } else { $error = "Invalid email or password."; }
        } else { $error = "Invalid email or password."; }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | BFC Hotel</title>
  <meta name="description" content="Login to your BFC Hotel account to place orders, track deliveries and enjoy exclusive offers.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <script>(function(){var t=localStorage.getItem('bfc-theme');if(t)document.documentElement.setAttribute('data-theme',t);else if(window.matchMedia('(prefers-color-scheme: dark)').matches)document.documentElement.setAttribute('data-theme','dark');})();</script>
  <link rel="stylesheet" href="styles.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html, body {
      height: 100%;
      overflow: hidden;
      font-family: 'Inter', sans-serif;
      background: #f9fafb;
    }

    /* ─── FIXED HEADER ─── */
    .auth-header {
      position: fixed;
      top: 0; left: 0; right: 0;
      height: 60px;
      background: #fff;
      border-bottom: 1px solid #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 48px;
      z-index: 1000;
      box-shadow: 0 1px 12px rgba(0,0,0,.06);
    }
    .logo-wrap { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .logo-wrap img { height: 36px; }
    .logo-text { font-size: 1.15rem; font-weight: 800; color: #111; }
    .logo-text span { color: #f59e0b; }
    .back-link {
      display: flex; align-items: center; gap: 8px;
      color: #555; font-size: .875rem; font-weight: 500;
      text-decoration: none; transition: color .2s;
    }
    .back-link:hover { color: #d97706; }

    /* ─── PAGE LAYOUT ─── */
    .auth-page {
      position: fixed;
      top: 60px; left: 0; right: 0; bottom: 0;
      display: flex;
      overflow: hidden;
    }

    /* ─── LEFT PANEL ─── */
    .auth-left {
      flex: 1;
      background: linear-gradient(150deg, #FFF8E1 0%, #FFF3CD 55%, #FFE082 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px;
      position: relative;
      overflow: hidden;
      border-right: 1px solid #FFD54F;
    }
    .auth-left::before {
      content: '';
      position: absolute; top: -80px; right: -80px;
      width: 300px; height: 300px;
      background: radial-gradient(circle, rgba(255,193,7,.22), transparent 70%);
      border-radius: 50%;
    }
    .auth-left::after {
      content: '';
      position: absolute; bottom: -70px; left: -60px;
      width: 260px; height: 260px;
      background: radial-gradient(circle, rgba(255,152,0,.16), transparent 70%);
      border-radius: 50%;
    }
    .auth-left-inner {
      position: relative; z-index: 1;
      text-align: center; width: 100%; max-width: 520px;
    }
    .brand-emoji { font-size: 1.9rem; margin-bottom: 10px; display: block; }
    .brand-name  { font-size: 1.75rem; font-weight: 900; color: #d97706; margin-bottom: 10px; }
    .brand-tagline { font-size: 1.2rem; font-weight: 800; color: #111; line-height: 1.35; margin-bottom: 8px; }
    .brand-sub { font-size: .875rem; color: #555; line-height: 1.7; margin-bottom: 22px; }

    /* ── Two-column row: images left, perks right ── */
    .left-content-row {
      display: flex;
      align-items: center;
      gap: 24px;
    }

    .food-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 8px; flex: 0 0 auto; width: 210px;
    }
    .food-tile {
      aspect-ratio: 1; border-radius: 12px; overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,.14);
      transition: transform .3s ease, box-shadow .3s ease;
    }
    .food-tile:hover { transform: scale(1.04); box-shadow: 0 10px 28px rgba(0,0,0,.2); }
    .food-tile img { width: 100%; height: 100%; object-fit: cover; }

    /* Perks slide-in animation */
    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(24px); }
      to   { opacity: 1; transform: translateX(0); }
    }
    .perks {
      flex: 1;
      display: flex; flex-direction: column; gap: 14px;
      text-align: left;
      animation: slideInRight .6s ease both;
      animation-delay: .15s;
    }
    .perk {
      display: flex; align-items: flex-start; gap: 12px;
      font-size: .875rem; font-weight: 500; color: #444;
      background: rgba(255,255,255,.55);
      border-radius: 10px;
      padding: 10px 12px;
      border: 1px solid rgba(255,213,79,.4);
      backdrop-filter: blur(4px);
      transition: transform .2s, box-shadow .2s;
    }
    .perk:hover { transform: translateX(4px); box-shadow: 0 4px 14px rgba(0,0,0,.07); }
    .perk-icon {
      width: 32px; height: 32px; flex-shrink: 0;
      border-radius: 8px; background: #fbbf24;
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-size: .8rem;
      box-shadow: 0 3px 8px rgba(245,158,11,.3);
    }
    .perk-text { display: flex; flex-direction: column; gap: 2px; }
    .perk-title { font-size: .85rem; font-weight: 700; color: #222; }
    .perk-desc  { font-size: .76rem; font-weight: 400; color: #666; }

    /* ─── RIGHT PANEL ─── */
    .auth-right {
      width: 460px;
      flex-shrink: 0;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px;
      overflow: hidden;
    }
    .auth-form-wrap { width: 100%; max-width: 360px; }

    .form-title     { font-size: 1.6rem; font-weight: 900; color: #111; letter-spacing: -.5px; margin-bottom: 4px; }
    .form-subtitle  { font-size: .875rem; color: #888; margin-bottom: 18px; }

    /* Alerts */
    .alert {
      display: flex; align-items: center; gap: 8px;
      padding: 9px 12px; border-radius: 8px;
      font-size: .82rem; font-weight: 500; margin-bottom: 12px;
    }
    .alert-error   { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }

    /* Fields */
    .field { margin-bottom: 14px; }
    .field label { display: block; font-size: .79rem; font-weight: 600; color: #444; margin-bottom: 5px; letter-spacing: .01em; }
    .field-wrap { position: relative; }
    .field-wrap .field-icon {
      position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
      color: #bbb; font-size: .87rem; pointer-events: none;
    }
    .field-wrap input {
      width: 100%; padding: 10px 13px 10px 38px;
      border: 1.5px solid #e5e7eb; border-radius: 10px;
      font-size: .875rem; font-family: 'Inter', sans-serif;
      color: #111; background: #fafafa; outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .field-wrap input:focus {
      border-color: #f59e0b;
      box-shadow: 0 0 0 3px rgba(245,158,11,.12);
      background: #fff;
    }
    .pw-wrap input { padding-right: 44px; }
    .pw-toggle {
      position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
      background: none; border: none; cursor: pointer;
      color: #bbb; font-size: .95rem; transition: color .2s; padding: 0;
    }
    .pw-toggle:hover { color: #555; }

    /* Submit */
    .submit-btn {
      width: 100%; padding: 11px;
      background: #fbbf24; color: #111;
      border: none; border-radius: 50px;
      font-weight: 800; font-size: .92rem;
      cursor: pointer; font-family: 'Inter', sans-serif;
      transition: all .2s; margin-top: 6px;
      letter-spacing: .01em;
    }
    .submit-btn:hover {
      background: #f59e0b; color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(245,158,11,.35);
    }

    .switch-txt { text-align: center; margin-top: 14px; font-size: .855rem; color: #888; }
    .switch-txt a { color: #d97706; font-weight: 700; text-decoration: none; }
    .switch-txt a:hover { text-decoration: underline; }

    .social-proof {
      display: flex; align-items: center; gap: 8px;
      justify-content: center; margin-top: 12px;
      color: #aaa; font-size: .76rem;
    }
    .social-proof i { color: #f59e0b; }

    @media(max-width: 960px) {
      .auth-left  { display: none; }
      .auth-right { width: 100%; padding: 40px 24px; }
    }
    @media(min-width: 961px) and (max-width: 1100px) {
      .food-grid { width: 180px; }
      .auth-left { padding: 32px; }
      .auth-left-inner { max-width: 460px; }
    }

    /* ─── DARK MODE ─── */
    [data-theme="dark"] html,
    [data-theme="dark"] body { background: #0F1117; }
    [data-theme="dark"] .auth-header { background: #1A1D27; border-color: #2A2D3A; box-shadow: 0 1px 12px rgba(0,0,0,.4); }
    [data-theme="dark"] .logo-text { color: #F1F5F9; }
    [data-theme="dark"] .back-link { color: #94A3B8; }
    [data-theme="dark"] .back-link:hover { color: #FFC107; }
    [data-theme="dark"] .auth-left {
      background: linear-gradient(150deg, #141720 0%, #1A1D27 55%, #1E2130 100%);
      border-color: #2A2D3A;
    }
    [data-theme="dark"] .brand-tagline { color: #F1F5F9; }
    [data-theme="dark"] .brand-sub { color: #94A3B8; }
    [data-theme="dark"] .perk { color: #CBD5E1; }
    [data-theme="dark"] .perk { color: #CBD5E1; background: rgba(255,255,255,.04); border-color: rgba(255,213,79,.12); }
    [data-theme="dark"] .perk-icon { background: #d97706; }
    [data-theme="dark"] .perk-title { color: #F1F5F9; }
    [data-theme="dark"] .perk-desc  { color: #64748B; }
    [data-theme="dark"] .auth-right { background: #1A1D27; }
    [data-theme="dark"] .form-title { color: #F1F5F9; }
    [data-theme="dark"] .form-subtitle { color: #64748B; }
    [data-theme="dark"] .field label { color: #94A3B8; }
    [data-theme="dark"] .field-wrap input {
      background: #0F1117; border-color: #2A2D3A;
      color: #F1F5F9;
    }
    [data-theme="dark"] .field-wrap input::placeholder { color: #3A3D4A; }
    [data-theme="dark"] .field-wrap input:focus { background: #141720; border-color: #FFC107; }
    [data-theme="dark"] .field-icon { color: #3A3D4A; }
    [data-theme="dark"] .pw-toggle { color: #3A3D4A; }
    [data-theme="dark"] .pw-toggle:hover { color: #94A3B8; }
    [data-theme="dark"] .switch-txt { color: #64748B; }
    [data-theme="dark"] .social-proof { color: #3A3D4A; }
    [data-theme="dark"] .alert-error { background: rgba(220,38,38,.1); border-color: rgba(220,38,38,.25); color: #FCA5A5; }
    [data-theme="dark"] .alert-success { background: rgba(22,163,74,.1); border-color: rgba(22,163,74,.25); color: #86EFAC; }
  </style>
</head>
<body>

<!-- FIXED HEADER -->
<header class="auth-header">
  <a href="index.html" class="logo-wrap">
    <img src="images/logo.png" alt="BFC Hotel">
    <span class="logo-text">BFC <span>Hotel</span></span>
  </a>
  <a href="menu.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Menu
  </a>
</header>

<!-- PAGE BODY -->
<div class="auth-page">

  <!-- LEFT -->
  <div class="auth-left">
    <div class="auth-left-inner">
      <span class="brand-emoji">🍴</span>
      <div class="brand-name">BFC Hotel</div>
      <h2 class="brand-tagline">Madurai's Best Bites,<br>Ordered Online</h2>
      <p class="brand-sub">Login to place orders, track deliveries, and enjoy exclusive member offers.</p>
      <div class="left-content-row">
        <div class="food-grid">
          <div class="food-tile"><img src="images/food1.jpg" alt="Biryani"></div>
          <div class="food-tile"><img src="images/food6.jpg" alt="Shawarma"></div>
          <div class="food-tile"><img src="images/food2.jpg" alt="Parotta"></div>
          <div class="food-tile"><img src="images/food7.jpg" alt="Mutton Biryani"></div>
        </div>
        <div class="perks">
          <div class="perk">
            <div class="perk-icon"><i class="fa-solid fa-leaf"></i></div>
            <div class="perk-text">
              <span class="perk-title">Fresh Every Order</span>
              <span class="perk-desc">Cooked fresh with quality ingredients</span>
            </div>
          </div>
          <div class="perk">
            <div class="perk-icon"><i class="fa-solid fa-tag"></i></div>
            <div class="perk-text">
              <span class="perk-title">Exclusive Discounts</span>
              <span class="perk-desc">Member-only deals on every order</span>
            </div>
          </div>
          <div class="perk">
            <div class="perk-icon"><i class="fa-solid fa-location-dot"></i></div>
            <div class="perk-text">
              <span class="perk-title">Real-Time Tracking</span>
              <span class="perk-desc">Follow your order from kitchen to door</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- RIGHT -->
  <div class="auth-right">
    <div class="auth-form-wrap">
      <h1 class="form-title">Welcome Back 👋</h1>
      <p class="form-subtitle">Login to continue your food journey.</p>

      <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Registration successful! Please login.</div>
      <?php endif; ?>
      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><i class="fa-solid fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="login.php" novalidate id="loginForm">
        <div class="field">
          <label for="loginEmail">Email Address</label>
          <div class="field-wrap">
            <i class="fa-solid fa-envelope field-icon"></i>
            <input type="email" id="loginEmail" name="email" placeholder="you@gmail.com" value="<?= htmlspecialchars($email) ?>" required>
          </div>
        </div>
        <div class="field">
          <label for="pwInput">Password</label>
          <div class="field-wrap pw-wrap">
            <i class="fa-solid fa-lock field-icon"></i>
            <input type="password" id="pwInput" name="password" placeholder="Enter your password" required>
            <button type="button" class="pw-toggle" onclick="togglePw('pwInput',this)">
              <i class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>
        <button type="submit" class="submit-btn">
          Login &nbsp;<i class="fa-solid fa-arrow-right"></i>
        </button>
      </form>

      <p class="switch-txt">Don't have an account? <a href="signup.php">Create one →</a></p>
      <div class="social-proof"><i class="fa-solid fa-users"></i> Trusted by 500+ food lovers in Madurai</div>
    </div>
  </div>

</div>

<script>
function togglePw(id, btn) {
  const input = document.getElementById(id);
  const icon  = btn.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.replace('fa-eye', 'fa-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.replace('fa-eye-slash', 'fa-eye');
  }
}
</script>
<script src="loader.js"></script>
<script src="theme.js"></script>
</body>
</html>
