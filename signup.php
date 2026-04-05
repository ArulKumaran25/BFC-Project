<?php
session_start();
require 'db.php';

$error = '';
$full_name = $email = $phone = $password = $confirm_password = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name        = trim($_POST['full_name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $phone            = trim($_POST['phone'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all required fields.";
    } elseif (!preg_match('/^[a-zA-Z0-9._]+@gmail\.com$/', $email)) {
        $error = "Please enter a valid Gmail address (e.g. example@gmail.com).";
    } elseif (!empty($phone) && !preg_match('/^\+?[0-9\s\-]{10,15}$/', $phone)) {
        $error = "Please enter a valid phone number.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[\W]/', $password)) {
        $error = "Password must be 8+ chars with 1 uppercase, 1 number, 1 special character.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Email address is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $full_name, $email, $phone, $hashed);
            if ($insert->execute()) { header("Location: login.php?registered=1"); exit; }
            else { $error = "Registration failed. Please try again later."; }
            $insert->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account | BFC Hotel</title>
  <meta name="description" content="Sign up for a BFC Hotel account to place orders, track meals and get exclusive offers in Madurai.">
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
    .brand-name  { font-size: 1.65rem; font-weight: 900; color: #d97706; margin-bottom: 10px; }
    .brand-tagline { font-size: 1.1rem; font-weight: 800; color: #111; line-height: 1.35; margin-bottom: 8px; }
    .brand-sub { font-size: .875rem; color: #555; line-height: 1.7; margin-bottom: 20px; }

    /* ── Two-column row: images left, perks right ── */
    .left-content-row {
      display: flex;
      align-items: center;
      gap: 22px;
    }

    .food-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 8px; flex: 0 0 auto; width: 200px;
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
      display: flex; flex-direction: column; gap: 13px;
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
      width: 500px;
      flex-shrink: 0;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 48px;
      overflow: hidden;
    }
    .auth-form-wrap { width: 100%; max-width: 400px; }

    .form-title    { font-size: 1.65rem; font-weight: 900; color: #111; letter-spacing: -.5px; margin-bottom: 5px; }
    .form-subtitle { font-size: .875rem; color: #888; margin-bottom: 22px; }

    /* Alert */
    .alert {
      display: flex; align-items: center; gap: 9px;
      padding: 10px 14px; border-radius: 9px;
      font-size: .84rem; font-weight: 500; margin-bottom: 16px;
    }
    .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    /* Fields */
    .field { margin-bottom: 14px; }
    .field label {
      display: block; font-size: .8rem; font-weight: 600;
      color: #444; margin-bottom: 5px; letter-spacing: .01em;
    }
    .req { color: #dc2626; }
    .opt { color: #aaa; font-weight: 400; font-size: .75rem; }

    .field-wrap { position: relative; }
    .field-icon {
      position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
      color: #bbb; font-size: .88rem; pointer-events: none;
    }
    .field-wrap input {
      width: 100%; padding: 11px 13px 11px 38px;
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
    .pw-wrap input { padding-right: 42px; }
    .pw-toggle {
      position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
      background: none; border: none; cursor: pointer;
      color: #bbb; font-size: .9rem; transition: color .2s; padding: 0;
    }
    .pw-toggle:hover { color: #555; }

    /* 2-column row */
    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    /* Password strength */
    .strength-bar-wrap { height: 3px; border-radius: 2px; background: #e5e7eb; margin-top: 5px; overflow: hidden; }
    .strength-fill     { height: 100%; width: 0%; border-radius: 2px; transition: all .3s; }
    .strength-label    { font-size: .72rem; font-weight: 600; color: #aaa; margin-top: 3px; display: block; }

    /* Submit */
    .submit-btn {
      width: 100%; padding: 12px;
      background: #fbbf24; color: #111;
      border: none; border-radius: 50px;
      font-weight: 800; font-size: .95rem;
      cursor: pointer; font-family: 'Inter', sans-serif;
      transition: all .2s; margin-top: 6px;
    }
    .submit-btn:hover {
      background: #f59e0b; color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(245,158,11,.35);
    }

    .switch-txt { text-align: center; margin-top: 16px; font-size: .875rem; color: #888; }
    .switch-txt a { color: #d97706; font-weight: 700; text-decoration: none; }
    .switch-txt a:hover { text-decoration: underline; }

    @media(max-width: 960px) {
      .auth-left  { display: none; }
      .auth-right { width: 100%; padding: 36px 24px; }
    }
    @media(min-width: 961px) and (max-width: 1100px) {
      .food-grid { width: 170px; }
      .auth-left { padding: 28px; }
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
    [data-theme="dark"] .req { color: #FCA5A5; }
    [data-theme="dark"] .opt { color: #3A3D4A; }
    [data-theme="dark"] .field-wrap input {
      background: #0F1117; border-color: #2A2D3A;
      color: #F1F5F9;
    }
    [data-theme="dark"] .field-wrap input::placeholder { color: #3A3D4A; }
    [data-theme="dark"] .field-wrap input:focus { background: #141720; border-color: #FFC107; }
    [data-theme="dark"] .field-icon { color: #3A3D4A; }
    [data-theme="dark"] .pw-toggle { color: #3A3D4A; }
    [data-theme="dark"] .pw-toggle:hover { color: #94A3B8; }
    [data-theme="dark"] .strength-bar-wrap { background: #2A2D3A; }
    [data-theme="dark"] .strength-label { color: #64748B; }
    [data-theme="dark"] .switch-txt { color: #64748B; }
    [data-theme="dark"] .alert-error { background: rgba(220,38,38,.1); border-color: rgba(220,38,38,.25); color: #FCA5A5; }
  </style>
</head>
<body>

<!-- FIXED HEADER -->
<header class="auth-header">
  <a href="index.html" class="logo-wrap">
    <img src="images/logo.png" alt="BFC Hotel">
    <span class="logo-text">BFC <span>Hotel</span></span>
  </a>
  <a href="login.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Login
  </a>
</header>

<!-- PAGE BODY -->
<div class="auth-page">

  <!-- LEFT -->
  <div class="auth-left">
    <div class="auth-left-inner">
      <span class="brand-emoji">🍴</span>
      <div class="brand-name">BFC Hotel</div>
      <h2 class="brand-tagline">Join Madurai's Favourite<br>Food Community</h2>
      <p class="brand-sub">Create your account and enjoy exclusive member discounts, faster checkout, and real-time order tracking.</p>
      <div class="left-content-row">
        <div class="food-grid">
          <div class="food-tile"><img src="images/food3.jpg" alt=""></div>
          <div class="food-tile"><img src="images/food8.jpg" alt=""></div>
          <div class="food-tile"><img src="images/food5.jpg" alt=""></div>
          <div class="food-tile"><img src="images/food4.jpg" alt=""></div>
        </div>
        <div class="perks">
          <div class="perk">
            <div class="perk-icon"><i class="fa-solid fa-tag"></i></div>
            <div class="perk-text">
              <span class="perk-title">Member Offers</span>
              <span class="perk-desc">Exclusive deals &amp; discounts</span>
            </div>
          </div>
          <div class="perk">
            <div class="perk-icon"><i class="fa-solid fa-receipt"></i></div>
            <div class="perk-text">
              <span class="perk-title">Order History</span>
              <span class="perk-desc">Full history &amp; live tracking</span>
            </div>
          </div>
          <div class="perk">
            <div class="perk-icon"><i class="fa-solid fa-bolt"></i></div>
            <div class="perk-text">
              <span class="perk-title">Faster Checkout</span>
              <span class="perk-desc">Saved details, one-tap orders</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="auth-right">
    <div class="auth-form-wrap">
      <h1 class="form-title">Create Account 🎉</h1>
      <p class="form-subtitle">Fill in your details to get started.</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error">
          <i class="fa-solid fa-exclamation-circle"></i>
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="signup.php" novalidate>

        <!-- Full Name -->
        <div class="field">
          <label for="fullName">Full Name <span class="req">*</span></label>
          <div class="field-wrap">
            <i class="fa-solid fa-user field-icon"></i>
            <input type="text" id="fullName" name="full_name" placeholder="John Doe" value="<?= htmlspecialchars($full_name) ?>">
          </div>
        </div>

        <!-- Email -->
        <div class="field">
          <label for="signupEmail">Email Address <span class="req">*</span></label>
          <div class="field-wrap">
            <i class="fa-solid fa-envelope field-icon"></i>
            <input type="email" id="signupEmail" name="email" placeholder="you@gmail.com" value="<?= htmlspecialchars($email) ?>">
          </div>
        </div>

        <!-- Phone -->
        <div class="field">
          <label for="signupPhone">Phone Number <span class="opt">(Optional)</span></label>
          <div class="field-wrap">
            <i class="fa-solid fa-phone field-icon"></i>
            <input type="tel" id="signupPhone" name="phone" placeholder="+91 98765 43210" value="<?= htmlspecialchars($phone) ?>">
          </div>
        </div>

        <!-- Password Row: 2 columns -->
        <div class="field-row">
          <div class="field">
            <label for="pw1">Password <span class="req">*</span></label>
            <div class="field-wrap pw-wrap">
              <i class="fa-solid fa-lock field-icon"></i>
              <input type="password" id="pw1" name="password" placeholder="Min 8 chars" oninput="checkStrength(this.value)">
              <button type="button" class="pw-toggle" onclick="togglePw('pw1',this)"><i class="fa-solid fa-eye"></i></button>
            </div>
            <div class="strength-bar-wrap"><div class="strength-fill" id="strengthFill"></div></div>
            <span class="strength-label" id="strengthLabel"></span>
          </div>

          <div class="field">
            <label for="pw2">Confirm Password <span class="req">*</span></label>
            <div class="field-wrap pw-wrap">
              <i class="fa-solid fa-lock field-icon"></i>
              <input type="password" id="pw2" name="confirm_password" placeholder="Retype password">
              <button type="button" class="pw-toggle" onclick="togglePw('pw2',this)"><i class="fa-solid fa-eye"></i></button>
            </div>
          </div>
        </div>

        <button type="submit" class="submit-btn">
          Create Account &nbsp;<i class="fa-solid fa-user-plus"></i>
        </button>
      </form>

      <p class="switch-txt">Already have an account? <a href="login.php">Login →</a></p>
    </div>
  </div>

</div>

<script>
function togglePw(id, btn) {
  const input = document.getElementById(id);
  const icon  = btn.querySelector('i');
  if (input.type === 'password') { input.type = 'text'; icon.classList.replace('fa-eye','fa-eye-slash'); }
  else { input.type = 'password'; icon.classList.replace('fa-eye-slash','fa-eye'); }
}

function checkStrength(pw) {
  const fill  = document.getElementById('strengthFill');
  const label = document.getElementById('strengthLabel');
  let score = 0;
  if (pw.length >= 8)    score++;
  if (/[A-Z]/.test(pw)) score++;
  if (/[0-9]/.test(pw)) score++;
  if (/[\W]/.test(pw))  score++;
  const levels = [
    { w: '0%',   color: 'transparent', text: '' },
    { w: '25%',  color: '#ef4444',     text: 'Weak' },
    { w: '50%',  color: '#f97316',     text: 'Fair' },
    { w: '75%',  color: '#eab308',     text: 'Good' },
    { w: '100%', color: '#16a34a',     text: 'Strong ✓' },
  ];
  const l = levels[score];
  fill.style.width      = l.w;
  fill.style.background = l.color;
  label.textContent     = l.text;
  label.style.color     = l.color;
}
</script>
<script src="loader.js"></script>
</body>
</html>
