<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart | BFC Hotel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <script>(function(){var t=localStorage.getItem('bfc-theme');if(t)document.documentElement.setAttribute('data-theme',t);else if(window.matchMedia('(prefers-color-scheme: dark)').matches)document.documentElement.setAttribute('data-theme','dark');})();</script>
  <link rel="stylesheet" href="styles.css">
  <style>
    body { background:var(--grey-50); padding-top:var(--nav-h); min-height:100vh; }

    .page-wrap { max-width:1100px; margin:0 auto; padding:32px 5% 80px; }

    .page-hero { margin-bottom:28px; }
    .page-hero h1 { font-size:1.65rem; font-weight:900; color:var(--black); letter-spacing:-.5px; }
    .page-hero p  { font-size:.88rem; color:var(--grey-500); margin-top:4px; }
    .breadcrumb   { display:flex; align-items:center; gap:6px; font-size:.78rem; color:var(--grey-500); margin-bottom:16px; }
    .breadcrumb a { color:var(--grey-500); transition:color var(--t); }
    .breadcrumb a:hover { color:var(--yellow-deeper); }
    .breadcrumb i { font-size:.6rem; }

    /* 2-COLUMN LAYOUT */
    .cart-layout { display:grid; grid-template-columns:1fr 360px; gap:24px; align-items:start; }

    /* CART ITEMS */
    .cart-items-wrap { display:flex; flex-direction:column; gap:14px; }
    .cart-item-card  { background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--r-lg); padding:18px; display:flex; align-items:center; gap:16px; transition:all var(--t); }
    .cart-item-card:hover { box-shadow:var(--shadow-md); border-color:var(--yellow); transform:translateX(2px); }
    .cart-item-img { width:82px; height:82px; border-radius:var(--r-md); object-fit:cover; flex-shrink:0; }
    .cart-item-info { flex:1; min-width:0; }
    .cart-item-name { font-size:.95rem; font-weight:700; color:var(--black); margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .cart-item-unit { font-size:.78rem; color:var(--grey-500); margin-bottom:12px; }
    .cart-item-row  { display:flex; align-items:center; justify-content:space-between; }
    .cart-item-total { font-size:1.05rem; font-weight:800; color:var(--black); }
    .cart-remove-btn { width:32px; height:32px; border:1px solid var(--grey-200); background:var(--white); border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--grey-500); font-size:.8rem; transition:all var(--t); flex-shrink:0; }
    .cart-remove-btn:hover { background:var(--error-bg); border-color:var(--error); color:var(--error); }

    /* EMPTY STATE */
    .empty-cart { background:var(--white); border:1px solid var(--grey-100); border-radius:var(--r-xl); padding:72px 40px; text-align:center; display:none; }
    .empty-icon  { font-size:4rem; margin-bottom:20px; }
    .empty-cart h2 { font-size:1.4rem; font-weight:800; color:var(--black); margin-bottom:8px; }
    .empty-cart p  { font-size:.9rem; color:var(--grey-500); margin-bottom:28px; }

    /* ORDER SUMMARY */
    .summary-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--r-xl); padding:24px; position:sticky; top:calc(var(--nav-h) + 20px); border-top:3px solid var(--yellow); }
    .summary-title { font-size:1.1rem; font-weight:800; color:var(--black); margin-bottom:20px; }
    .summary-row { display:flex; align-items:center; justify-content:space-between; font-size:.875rem; color:var(--grey-700); margin-bottom:12px; }
    .summary-row.total { font-size:1.1rem; font-weight:800; color:var(--black); border-top:1px solid var(--grey-100); padding-top:14px; margin-top:6px; margin-bottom:0; }
    .summary-row.total span:last-child { color:var(--yellow-deeper); }
    .delivery-badge { display:inline-flex; align-items:center; gap:5px; background:var(--success-bg); color:var(--success); font-size:.72rem; font-weight:700; padding:3px 8px; border-radius:var(--r-sm); }
    .checkout-cta { width:100%; padding:15px; background:var(--yellow); color:var(--black); border:none; border-radius:var(--r-pill); font-weight:800; font-size:1rem; cursor:pointer; font-family:var(--font); transition:all var(--t); margin-top:18px; display:flex; align-items:center; justify-content:center; gap:8px; }
    .checkout-cta:hover { background:var(--yellow-dark); color:var(--white); transform:translateY(-2px); box-shadow:var(--shadow-y); }
    .continue-link { display:block; text-align:center; margin-top:14px; font-size:.82rem; color:var(--grey-500); }
    .continue-link a { color:var(--yellow-deeper); font-weight:600; }

    /* PROMO INPUT */
    .promo-row { display:flex; gap:8px; margin-bottom:16px; }
    .promo-input { flex:1; padding:10px 14px; border:1.5px solid var(--border-color); border-radius:var(--r-pill); font-size:.82rem; outline:none; font-family:var(--font); transition:border-color var(--t); background:var(--bg-input); color:var(--text-primary); }
    .promo-input:focus { border-color:var(--yellow); }
    .promo-btn { padding:10px 16px; background:var(--grey-100); border:none; border-radius:var(--r-pill); font-size:.78rem; font-weight:700; cursor:pointer; font-family:var(--font); color:var(--text-secondary); transition:all var(--t); white-space:nowrap; }
    .promo-btn:hover { background:var(--yellow-light); color:var(--yellow-deeper); }

    @media(max-width:768px){ .cart-layout{grid-template-columns:1fr} .summary-card{position:static} }
    @media(max-width:480px){ .cart-item-card{flex-wrap:wrap} .cart-item-img{width:70px;height:70px} }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="bfc-nav" id="navbar">
  <a href="index.html" class="nav-logo">
    <img src="images/logo.png" alt="BFC Hotel">
    <span class="nav-logo-text">BFC <span>Hotel</span></span>
  </a>
  <div class="nav-spacer"></div>
  <ul class="nav-links">
    <li><a href="index.html">Home</a></li>
    <li><a href="menu.php">Menu</a></li>
  </ul>
  <a href="cart.php" class="nav-cart-link" style="background:var(--black);color:var(--white)">
    <i class="fa-solid fa-cart-shopping"></i> Cart
    <span class="nav-cart-badge" id="navCartBadge">0</span>
  </a>
  <?php if(isset($_SESSION['user_id'])): ?>
  <div class="nav-user-wrap">
    <button class="nav-user-btn" id="userMenuBtn">
      <span class="nav-user-avatar"><?= strtoupper(substr($_SESSION['user_name']??'U',0,1)) ?></span>
      <?= htmlspecialchars($_SESSION['user_name']??'User') ?>
      <i class="fa-solid fa-chevron-down" style="font-size:.6rem;color:var(--grey-500)"></i>
    </button>
    <div class="nav-dropdown" id="userDropdown">
      <a href="logout.php" class="danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
  </div>
  <?php else: ?>
  <a href="login.php" class="nav-login-btn"><i class="fa-solid fa-user"></i> Login</a>
  <?php endif; ?>
  <button class="hamburger" id="hamburgerBtn"><span></span><span></span><span></span></button>
</nav>

<!-- MOBILE DRAWER -->
<div class="drawer-overlay" id="drawerOverlay"></div>
<div class="mobile-drawer" id="mobileDrawer">
  <div class="drawer-head">
    <span class="nav-logo-text">BFC <span style="color:var(--yellow-dark)">Hotel</span></span>
    <button class="drawer-close" id="drawerClose">✕</button>
  </div>
  <nav class="drawer-nav">
    <a href="index.html"><i class="fa-solid fa-home"></i> Home</a>
    <a href="menu.php"><i class="fa-solid fa-utensils"></i> Menu</a>
    <?php if(isset($_SESSION['user_id'])): ?>
    <a href="logout.php" style="color:var(--error)"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    <?php else: ?>
    <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login / Sign Up</a>
    <?php endif; ?>
  </nav>
</div>

<div class="page-wrap">
  <!-- BREADCRUMB -->
  <div class="breadcrumb">
    <a href="index.html">Home</a><i class="fa-solid fa-chevron-right"></i>
    <a href="menu.php">Menu</a><i class="fa-solid fa-chevron-right"></i>
    <span>Cart</span>
  </div>

  <div class="page-hero">
    <h1>Your Cart 🛒</h1>
    <p id="cartSubtitle">Loading your items…</p>
  </div>

  <!-- EMPTY STATE -->
  <div class="empty-cart" id="emptyCartMsg">
    <div class="empty-icon">🛒</div>
    <h2>Your cart is empty!</h2>
    <p>Looks like you haven't added anything yet. Browse our menu and pick your favourites.</p>
    <a href="menu.php" class="btn btn-primary-lg">Browse Menu <i class="fa-solid fa-arrow-right"></i></a>
  </div>

  <!-- SKELETON — visible immediately, removed by renderCart() -->
  <div class="sk-cart-wrap" id="cartSkeleton" style="max-width:700px">
    <div class="sk-cart-item"><div class="sk-cart-img skeleton"></div><div class="sk-cart-info"><div class="sk-cart-line skeleton w60"></div><div class="sk-cart-line skeleton w35"></div><div class="sk-cart-actions"><div class="sk-cart-stepper skeleton"></div><div class="sk-cart-total skeleton"></div></div></div><div class="sk-cart-remove skeleton"></div></div>
    <div class="sk-cart-item"><div class="sk-cart-img skeleton"></div><div class="sk-cart-info"><div class="sk-cart-line skeleton w60"></div><div class="sk-cart-line skeleton w35"></div><div class="sk-cart-actions"><div class="sk-cart-stepper skeleton"></div><div class="sk-cart-total skeleton"></div></div></div><div class="sk-cart-remove skeleton"></div></div>
    <div class="sk-cart-item"><div class="sk-cart-img skeleton"></div><div class="sk-cart-info"><div class="sk-cart-line skeleton w60"></div><div class="sk-cart-line skeleton w35"></div><div class="sk-cart-actions"><div class="sk-cart-stepper skeleton"></div><div class="sk-cart-total skeleton"></div></div></div><div class="sk-cart-remove skeleton"></div></div>
  </div>

  <!-- CART LAYOUT -->
  <div class="cart-layout" id="cartLayout" style="display:none">
    <!-- LEFT: ITEMS -->
    <div class="cart-items-wrap" id="cartItemsWrap">

    <!-- RIGHT: SUMMARY -->
    <div class="summary-card">
      <div class="summary-title">Order Summary</div>

      <div class="promo-row">
        <input type="text" class="promo-input" placeholder="Promo / Offer code" id="promoInput">
        <button class="promo-btn" onclick="applyPromo()">Apply</button>
      </div>

      <div class="summary-row"><span>Subtotal</span><span id="summarySubtotal">₹0</span></div>
      <div class="summary-row"><span>Delivery</span><span class="delivery-badge"><i class="fa-solid fa-check"></i> FREE</span></div>
      <div class="summary-row total"><span>Total</span><span id="summaryTotal">₹0</span></div>

      <button class="checkout-cta" onclick="proceedCheckout()">
        Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
      </button>
      <div class="continue-link"><a href="menu.php">← Continue shopping</a></div>
    </div>
  </div>
</div>

<script>
// NAVBAR
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>10));
const hamburger=document.getElementById('hamburgerBtn'),drawer=document.getElementById('mobileDrawer'),overlay=document.getElementById('drawerOverlay'),drawerClose=document.getElementById('drawerClose');
function openDrawer(){drawer.classList.add('open');overlay.classList.add('open');document.body.style.overflow='hidden';}
function closeDrawer(){drawer.classList.remove('open');overlay.classList.remove('open');document.body.style.overflow='';}
hamburger.addEventListener('click',openDrawer);drawerClose.addEventListener('click',closeDrawer);overlay.addEventListener('click',closeDrawer);
const userMenuBtn=document.getElementById('userMenuBtn');
if(userMenuBtn){ userMenuBtn.addEventListener('click',e=>{e.stopPropagation();document.getElementById('userDropdown').classList.toggle('open');}); document.addEventListener('click',()=>document.getElementById('userDropdown')?.classList.remove('open')); }

// CART
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function renderCart() {
  localStorage.setItem('cart', JSON.stringify(cart));
  const wrap     = document.getElementById('cartItemsWrap');
  const empty    = document.getElementById('emptyCartMsg');
  const layout   = document.getElementById('cartLayout');
  const subtitle = document.getElementById('cartSubtitle');

  let total = 0;
  cart.forEach(i => total += (parseFloat(i.price)||0) * (parseInt(i.qty)||1));

  document.getElementById('navCartBadge').textContent = cart.reduce((s,i)=>s+i.qty,0);

  const sk = document.getElementById('cartSkeleton');
  if (sk) sk.remove();

  if (cart.length === 0) {
    empty.style.display  = 'block';
    layout.style.display = 'none';
    subtitle.textContent = 'Your cart is empty.';
    return;
  }

  empty.style.display  = 'none';
  layout.style.display = 'grid';
  subtitle.textContent = cart.length + ' item' + (cart.length>1?'s':'') + ' in your cart';

  wrap.innerHTML = cart.map((item,idx) => {
    const price = parseFloat(item.price)||0;
    const qty   = parseInt(item.qty)||1;
    const delay = (idx * 0.07).toFixed(2);
    return `<div class="cart-item-card cart-animate" style="animation-delay:${delay}s">
      <img class="cart-item-img" src="${item.image}" alt="${item.name}" onerror="this.src='images/placeholder.jpg'">
      <div class="cart-item-info">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-unit">₹${price} each</div>
        <div class="cart-item-row">
          <div class="qty-stepper">
            <button class="qty-btn" onclick="updateQty(${idx},-1)">−</button>
            <span class="qty-num">${qty}</span>
            <button class="qty-btn" onclick="updateQty(${idx},1)">+</button>
          </div>
          <span class="cart-item-total">₹${(price*qty).toLocaleString('en-IN')}</span>
        </div>
      </div>
      <button class="cart-remove-btn" onclick="removeItem(${idx})" title="Remove"><i class="fa-solid fa-trash"></i></button>
    </div>`;
  }).join('');

  document.getElementById('summarySubtotal').textContent = '₹'+total.toLocaleString('en-IN');
  document.getElementById('summaryTotal').textContent    = '₹'+total.toLocaleString('en-IN');
}

function updateQty(idx, delta) {
  if (cart[idx].qty + delta > 0) {
    cart[idx].qty += delta;
    renderCart();
  } else {
    BFCAlert.confirm(
      'Remove Item',
      'Remove "'+cart[idx].name+'" from your cart?',
      {confirmText:'Yes, Remove', cancelText:'Keep it', danger:true}
    ).then(function(ok){ if(ok){ cart.splice(idx,1); renderCart(); } });
  }
}

function removeItem(idx) {
  BFCAlert.confirm(
    'Remove Item',
    'Remove "'+cart[idx].name+'" from your cart?',
    {confirmText:'Yes, Remove', cancelText:'Keep it', danger:true}
  ).then(function(ok){ if(ok){ cart.splice(idx,1); renderCart(); } });
}

function proceedCheckout() {
  if(typeof enforceServiceable==='function'&&!enforceServiceable()) return;
  const btn = document.querySelector('.checkout-cta');
  if (btn && window.BFCLoader) {
    BFCLoader.btnLoad(btn, 'Taking you to checkout');
  }
  setTimeout(() => { window.location.href='checkout.php'; }, 300);
}

function applyPromo() {
  const code = document.getElementById('promoInput').value.trim().toUpperCase();
  if(!code){ BFCAlert.toast('Please enter a promo code.','warning'); return; }
  BFCAlert.toast('\''+code+'\' noted — promo codes apply automatically at checkout!','info',4000);
}

renderCart();
</script>
<script src="bfc-alerts.js"></script>
<script src="loader.js"></script>
<script src="theme.js"></script>
<script src="location_manager.js"></script>
</body>
</html>
