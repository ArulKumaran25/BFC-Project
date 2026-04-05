<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout | BFC Hotel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <script>(function(){var t=localStorage.getItem('bfc-theme');if(t)document.documentElement.setAttribute('data-theme',t);else if(window.matchMedia('(prefers-color-scheme: dark)').matches)document.documentElement.setAttribute('data-theme','dark');})();</script>
  <link rel="stylesheet" href="styles.css">
  <style>
    body { background:var(--bg-page); padding-top:var(--nav-h); min-height:100vh; color:var(--text-primary); }
    .page-wrap { max-width:1060px; margin:0 auto; padding:28px 5% 80px; }
    .breadcrumb { display:flex; align-items:center; gap:6px; font-size:.78rem; color:var(--grey-500); margin-bottom:20px; }
    .breadcrumb a { color:var(--grey-500); transition:color var(--t); }
    .breadcrumb a:hover { color:var(--yellow-deeper); }
    .breadcrumb i { font-size:.6rem; }

    /* PROGRESS BAR */
    .progress-bar { display:flex; align-items:center; justify-content:center; gap:0; margin-bottom:32px; }
    .progress-step { display:flex; flex-direction:column; align-items:center; gap:6px; position:relative; }
    .progress-step .step-circle { width:36px; height:36px; border-radius:50%; border:2px solid var(--grey-200); background:var(--white); display:flex; align-items:center; justify-content:center; font-size:.78rem; font-weight:700; color:var(--grey-500); transition:all var(--t); z-index:1; }
    .progress-step.done .step-circle  { background:var(--success); border-color:var(--success); color:var(--white); }
    .progress-step.active .step-circle { background:var(--yellow); border-color:var(--yellow); color:var(--black); }
    .progress-step .step-label { font-size:.72rem; font-weight:600; color:var(--grey-500); white-space:nowrap; }
    .progress-step.done .step-label   { color:var(--success); }
    .progress-step.active .step-label { color:var(--yellow-deeper); font-weight:700; }
    .progress-line { width:80px; height:2px; background:var(--grey-200); margin-bottom:18px; flex-shrink:0; }
    .progress-line.done { background:var(--success); }

    /* 2-COL LAYOUT */
    .checkout-layout { display:grid; grid-template-columns:1fr 360px; gap:24px; align-items:start; }

    /* GLASS CARD */
    .co-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--r-xl); padding:28px; margin-bottom:20px; transition:box-shadow var(--t); }
    .co-card:hover { box-shadow:var(--shadow-md); }
    .co-card-title { font-size:1.1rem; font-weight:800; color:var(--text-primary); margin-bottom:20px; display:flex; align-items:center; gap:10px; }
    .co-card-title i { color:var(--yellow-deeper); }

    /* PAYMENT */
    .payment-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:4px; }
    .payment-opt { border:2px solid var(--border-color); border-radius:var(--r-lg); padding:18px 14px; text-align:center; cursor:pointer; transition:all var(--t) var(--ease-spring); background:var(--bg-card); }
    .payment-opt:hover  { border-color:var(--yellow); background:var(--yellow-light); transform:translateY(-2px); }
    .payment-opt.active { border-color:var(--yellow); background:var(--yellow-light); transform:translateY(-2px); box-shadow:var(--shadow-y); }
    .payment-opt i { font-size:1.6rem; display:block; margin-bottom:8px; color:var(--grey-500); }
    .payment-opt.active i { color:var(--yellow-deeper); }
    .payment-opt div { font-size:.82rem; font-weight:600; color:var(--grey-700); }
    .payment-opt.active div { color:var(--yellow-deeper); }

    /* SUBMIT */
    .place-btn { width:100%; padding:15px; background:var(--yellow); color:var(--black); border:none; border-radius:var(--r-pill); font-weight:800; font-size:1.05rem; cursor:pointer; font-family:var(--font); transition:all var(--t); display:flex; align-items:center; justify-content:center; gap:9px; margin-top:4px; }
    .place-btn:hover:not(:disabled) { background:var(--yellow-dark); color:var(--white); transform:translateY(-2px); box-shadow:var(--shadow-y); }
    .place-btn:disabled { opacity:.55; cursor:not-allowed; transform:none; }

    /* SUMMARY CARD */
    .summary-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--r-xl); padding:24px; position:sticky; top:calc(var(--nav-h)+18px); border-top:3px solid var(--yellow); }
    .summary-title { font-size:1.05rem; font-weight:800; color:var(--black); margin-bottom:18px; }
    .summary-item { display:flex; justify-content:space-between; align-items:flex-start; padding:10px 0; border-bottom:1px solid var(--grey-100); font-size:.85rem; }
    .summary-item:last-of-type { border-bottom:none; }
    .summary-item-name { color:var(--grey-700); max-width:160px; }
    .summary-item-qty  { color:var(--grey-500); font-size:.78rem; }
    .summary-item-price { font-weight:700; color:var(--black); }
    .summary-total { display:flex; justify-content:space-between; align-items:center; border-top:2px solid var(--grey-100); padding-top:14px; margin-top:6px; }
    .summary-total span:first-child { font-size:1rem; font-weight:700; color:var(--black); }
    .summary-total span:last-child  { font-size:1.2rem; font-weight:900; color:var(--yellow-deeper); }

    /* ERROR */
    .error-box { background:var(--error-bg); color:var(--error); border-left:4px solid var(--error); padding:13px 16px; border-radius:var(--r-md); font-size:.85rem; font-weight:500; margin-bottom:16px; display:none; }

    /* COOKING OVERLAY — see styles.css .cooking-overlay */

    @media(max-width:768px){ .checkout-layout{grid-template-columns:1fr} .summary-card{position:static} .progress-line{width:40px} }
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
  <a href="cart.php" class="nav-login-btn"><i class="fa-solid fa-arrow-left"></i> Back to Cart</a>
  <?php if(isset($_SESSION['user_id'])): ?>
  <div class="nav-user-wrap">
    <button class="nav-user-btn" id="userMenuBtn">
      <span class="nav-user-avatar"><?= strtoupper(substr($_SESSION['user_name']??'U',0,1)) ?></span>
      <?= htmlspecialchars($_SESSION['user_name']??'User') ?>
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
<div class="drawer-overlay" id="drawerOverlay"></div>
<div class="mobile-drawer" id="mobileDrawer">
  <div class="drawer-head"><span class="nav-logo-text">BFC <span style="color:var(--yellow-dark)">Hotel</span></span><button class="drawer-close" id="drawerClose">✕</button></div>
  <nav class="drawer-nav">
    <a href="index.html"><i class="fa-solid fa-home"></i> Home</a>
    <a href="menu.php"><i class="fa-solid fa-utensils"></i> Menu</a>
    <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
  </nav>
</div>

<div class="page-wrap">
  <!-- BREADCRUMB -->
  <div class="breadcrumb">
    <a href="index.html">Home</a><i class="fa-solid fa-chevron-right"></i>
    <a href="menu.php">Menu</a><i class="fa-solid fa-chevron-right"></i>
    <a href="cart.php">Cart</a><i class="fa-solid fa-chevron-right"></i>
    <span>Checkout</span>
  </div>

  <!-- PROGRESS -->
  <div class="progress-bar">
    <div class="progress-step done">
      <div class="step-circle"><i class="fa-solid fa-check"></i></div>
      <span class="step-label">Cart</span>
    </div>
    <div class="progress-line done"></div>
    <div class="progress-step active">
      <div class="step-circle">2</div>
      <span class="step-label">Details</span>
    </div>
    <div class="progress-line"></div>
    <div class="progress-step">
      <div class="step-circle">3</div>
      <span class="step-label">Payment</span>
    </div>
    <div class="progress-line"></div>
    <div class="progress-step">
      <div class="step-circle">4</div>
      <span class="step-label">Confirm</span>
    </div>
  </div>

  <div class="checkout-layout">
    <!-- LEFT FORM -->
    <div>
      <div class="co-card">
        <div class="co-card-title"><i class="fa-solid fa-location-dot"></i> Delivery Details</div>
        <div class="error-box" id="errorMsg"></div>
        <form id="checkoutForm">
          <div class="form-group">
            <label class="form-label">Full Name <span style="color:var(--error)">*</span></label>
            <div class="input-icon-wrap">
              <i class="fa-solid fa-user"></i>
              <input type="text" id="name" class="form-input" placeholder="John Doe" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number <span style="color:var(--error)">*</span></label>
            <div class="input-icon-wrap">
              <i class="fa-solid fa-phone"></i>
              <input type="tel" id="phone" class="form-input" placeholder="+91 98765 43210" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Delivery Address <span style="color:var(--error)">*</span></label>
            <div class="input-icon-wrap">
              <i class="fa-solid fa-map-pin" style="top:18px;transform:none"></i>
              <textarea id="address" class="form-input form-textarea" style="padding-left:40px;" placeholder="House No., Street, Area, City, PIN Code…" required></textarea>
            </div>
          </div>
        </form>
      </div>

      <div class="co-card">
        <div class="co-card-title"><i class="fa-solid fa-wallet"></i> Payment Method</div>
        <div class="payment-grid">
          <div class="payment-opt active" id="pay-cod" onclick="selectPayment('COD',this)">
            <i class="fa-solid fa-money-bill-wave"></i>
            <div>Cash on Delivery</div>
          </div>
          <div class="payment-opt" id="pay-upi" onclick="selectPayment('UPI',this)">
            <i class="fa-solid fa-qrcode"></i>
            <div>UPI / QR Code</div>
          </div>
        </div>
      </div>

      <button type="submit" form="checkoutForm" class="place-btn" id="submitBtn">
        Place Order &nbsp;<i class="fa-solid fa-check-circle"></i>
      </button>
    </div>

    <!-- RIGHT SUMMARY -->
    <div class="summary-card">
      <div class="summary-title">🧾 Order Summary</div>
      <div id="summaryItems">
        <div style="text-align:center;padding:20px;color:var(--grey-500);font-size:.85rem"><i class="fa-solid fa-spinner fa-spin"></i> Loading…</div>
      </div>
      <div class="summary-total">
        <span>Total</span>
        <span>₹<span id="total">0</span></span>
      </div>
    </div>
  </div>
</div>

<!-- COOKING OVERLAY (3-step food animation) -->
<div class="cooking-overlay" id="processing">
  <div>
    <!-- Step 1: Preparing -->
    <div class="cooking-step active" id="cstep1">
      <span class="cooking-icon plate">🍽️</span>
      <div class="cooking-title">Preparing your order…</div>
      <div class="cooking-subtitle">Checking all the details</div>
    </div>
    <!-- Step 2: Cooking -->
    <div class="cooking-step" id="cstep2">
      <span class="cooking-icon pot">🍳</span>
      <div class="steam-row"><div class="steam-puff"></div><div class="steam-puff"></div><div class="steam-puff"></div></div>
      <div class="cooking-title">Cooking fresh for you…</div>
      <div class="cooking-subtitle">Almost there, hang tight!</div>
    </div>
    <!-- Step 3: On the way -->
    <div class="cooking-step" id="cstep3">
      <span class="cooking-icon scooter">🛵</span>
      <div class="cooking-title">Getting ready to deliver!</div>
      <div class="cooking-subtitle">Your order is confirmed 🎉</div>
    </div>
    <!-- Step progress dots -->
    <div class="cooking-dots">
      <div class="cooking-dot active" id="cdot1"></div>
      <div class="cooking-dot" id="cdot2"></div>
      <div class="cooking-dot" id="cdot3"></div>
    </div>
    <!-- Progress bar -->
    <div class="cooking-bar-wrap">
      <div class="cooking-bar-fill" id="cookBarFill"></div>
    </div>
    <div class="cooking-hint">Please keep this page open…</div>
  </div>
</div>

<script>
// NAV
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>10));
const hamburger=document.getElementById('hamburgerBtn'),drawer=document.getElementById('mobileDrawer'),overlay=document.getElementById('drawerOverlay'),drawerClose=document.getElementById('drawerClose');
function openDrawer(){drawer.classList.add('open');overlay.classList.add('open');document.body.style.overflow='hidden';}
function closeDrawer(){drawer.classList.remove('open');overlay.classList.remove('open');document.body.style.overflow='';}
hamburger.addEventListener('click',openDrawer);drawerClose.addEventListener('click',closeDrawer);overlay.addEventListener('click',closeDrawer);
const userMenuBtn=document.getElementById('userMenuBtn');
if(userMenuBtn){ userMenuBtn.addEventListener('click',e=>{e.stopPropagation();document.getElementById('userDropdown').classList.toggle('open');}); document.addEventListener('click',()=>document.getElementById('userDropdown')?.classList.remove('open')); }

let cart=JSON.parse(localStorage.getItem('cart'))||[];
let selectedPayment='COD', orderTotal=0;

// SERVICEABILITY GUARD
(function(){
  const loc=localStorage.getItem('delivery_location'), sv=localStorage.getItem('is_serviceable');
  if(!loc||sv!=='true'){
    BFCAlert.show('warning','No Delivery Location','Please select a valid delivery location before checking out.',{
      btnText:'Select Location',
      onConfirm:function(){ window.location.href='menu.php'; }
    });
    return;
  }
})();

window.addEventListener('load',()=>{
  const savedLoc=localStorage.getItem('delivery_location');
  if(savedLoc){ const a=document.getElementById('address'); if(a&&!a.value) a.placeholder='House No., Street, '+savedLoc+'…'; }
  if(cart.length===0){ document.getElementById('summaryItems').innerHTML='<div style="text-align:center;padding:30px;color:var(--grey-500)"><i class="fa-solid fa-cart-shopping" style="font-size:2rem;margin-bottom:10px;display:block"></i><p>Your cart is empty!</p><a href="menu.php" style="color:var(--yellow-deeper);font-weight:700">Go to Menu →</a></div>'; return; }
  loadSummary();
});

function loadSummary(){
  let html=''; orderTotal=0;
  cart.forEach(item=>{
    const p=parseFloat(item.price)||0, q=parseInt(item.qty)||1, t=p*q;
    orderTotal+=t;
    html+=`<div class="summary-item"><div><div class="summary-item-name">${item.name}</div><div class="summary-item-qty">×${q}</div></div><div class="summary-item-price">₹${t.toLocaleString('en-IN')}</div></div>`;
  });
  document.getElementById('summaryItems').innerHTML=html;
  document.getElementById('total').textContent=orderTotal.toLocaleString('en-IN');
}

function selectPayment(m, el){
  selectedPayment=m.toUpperCase();
  document.querySelectorAll('.payment-opt').forEach(o=>o.classList.remove('active'));
  el.classList.add('active');
}

function showError(msg){
  const d=document.getElementById('errorMsg'); d.textContent=msg; d.style.display='block';
  d.scrollIntoView({behavior:'smooth',block:'center'}); setTimeout(()=>d.style.display='none',6000);
}

document.getElementById('checkoutForm').addEventListener('submit', async(e)=>{
  e.preventDefault();
  const name=document.getElementById('name').value.trim();
  const phone=document.getElementById('phone').value.trim();
  const address=document.getElementById('address').value.trim();
  if(!name||!phone||!address){ showError('Please fill all required fields marked with *'); return; }
  if(phone.length<10){ showError('Please enter a valid phone number (10+ digits)'); return; }
  if(cart.length===0){ showError('Your cart is empty!'); return; }

  const submitBtn=document.getElementById('submitBtn'), proc=document.getElementById('processing');
  submitBtn.disabled=true; submitBtn.innerHTML="Placing Order… <i class='fa-solid fa-spinner fa-spin'></i>"; proc.classList.add('active');

  try {
    const orderId='ORD'+Date.now();
    const res=await fetch('save_order.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({order_id:orderId,customer_name:name,phone,address,delivery_location:localStorage.getItem('delivery_location')||'',total_amount:orderTotal,payment_method:selectedPayment,items:cart,timestamp:new Date().toISOString()})});
    const text=await res.text(); let result;
    try{result=JSON.parse(text);}catch(err){showError('Server error. Please try again.');throw new Error('Invalid JSON: '+text);}
    if(result.success){
      localStorage.setItem('orderId',orderId); localStorage.setItem('orderTotal',orderTotal); localStorage.setItem('paymentMethod',selectedPayment);
      localStorage.removeItem('cart'); window.location.href='thankyou.php'; return;
    } else { showError(result.message||'Order saving failed!'); }
  } catch(err){ console.error(err); showError('Failed to save order. Please try again.'); }
  finally { submitBtn.disabled=false; submitBtn.innerHTML="Place Order &nbsp;<i class='fa-solid fa-check-circle'></i>"; proc.classList.remove('active'); }
});
</script>

<script>
/* ── Cooking Animation Driver ── */
(function(){
  var proc = document.getElementById('processing');
  if (!proc) return;
  var STEPS = [
    { step:'cstep1', dot:'cdot1', progress:'33%' },
    { step:'cstep2', dot:'cdot2', progress:'66%' },
    { step:'cstep3', dot:'cdot3', progress:'99%' },
  ];
  var cookTimer;

  function activateStep(idx) {
    STEPS.forEach(function(s, i) {
      var el  = document.getElementById(s.step);
      var dot = document.getElementById(s.dot);
      if (el)  el.classList.toggle('active', i === idx);
      if (dot) {
        dot.classList.toggle('active', i === idx);
        dot.classList.toggle('done',   i < idx);
      }
    });
    var bar = document.getElementById('cookBarFill');
    if (bar) bar.style.width = STEPS[idx].progress;
  }

  function startCooking() {
    activateStep(0);
    var cur = 0;
    cookTimer = setInterval(function() {
      cur = Math.min(cur + 1, STEPS.length - 1);
      activateStep(cur);
    }, 1350);
  }

  function stopCooking() {
    clearInterval(cookTimer);
    STEPS.forEach(function(s) {
      var el  = document.getElementById(s.step);
      var dot = document.getElementById(s.dot);
      if (el)  el.classList.remove('active');
      if (dot) dot.classList.remove('active','done');
    });
    var bar = document.getElementById('cookBarFill');
    if (bar) bar.style.width = '0%';
    /* Prime step 1 for next open */
    var s1 = document.getElementById('cstep1'), d1 = document.getElementById('cdot1');
    if (s1) s1.classList.add('active');
    if (d1) d1.classList.add('active');
  }

  /* Observe .active class changes on the overlay */
  var observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(m) {
      if (m.attributeName === 'class') {
        proc.classList.contains('active') ? startCooking() : stopCooking();
      }
    });
  });
  observer.observe(proc, { attributes: true });
})();
</script>
<script src="bfc-alerts.js"></script>
<script src="loader.js"></script>
<script src="theme.js"></script>
<script src="location_manager.js"></script>
</body>
</html>
