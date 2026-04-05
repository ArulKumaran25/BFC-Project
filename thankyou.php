<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmed! | BFC Hotel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <script>(function(){var t=localStorage.getItem('bfc-theme');if(t)document.documentElement.setAttribute('data-theme',t);else if(window.matchMedia('(prefers-color-scheme: dark)').matches)document.documentElement.setAttribute('data-theme','dark');})();</script>
  <link rel="stylesheet" href="styles.css">
  <style>
    body { background:var(--bg-page); padding-top:var(--nav-h); min-height:100vh; color:var(--text-primary); }

    .ty-page { max-width:600px; margin:40px auto; padding:0 5% 80px; }

    /* SUCCESS CARD */
    .success-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--r-xl); padding:44px 36px; text-align:center; box-shadow:var(--shadow-md); position:relative; overflow:hidden; animation:scaleIn .4s var(--ease-spring); }
    .success-card::before { content:''; position:absolute; top:0; left:0; right:0; height:4px; background:linear-gradient(90deg,var(--yellow),var(--yellow-dark)); }

    .check-ring { width:88px; height:88px; border-radius:50%; background:var(--success-bg); border:3px solid var(--success); display:flex; align-items:center; justify-content:center; margin:0 auto 20px; animation:bounceY 1.5s ease both; }
    .check-ring i { font-size:2.6rem; color:var(--success); }
    @keyframes bounceY { 0%,20%,50%,80%,100%{transform:translateY(0)} 40%{transform:translateY(-14px)} 60%{transform:translateY(-7px)} }

    .ty-title    { font-size:2rem; font-weight:900; color:var(--black); letter-spacing:-.5px; margin-bottom:6px; }
    .ty-subtitle { font-size:.95rem; color:var(--grey-500); margin-bottom:32px; }

    /* ORDER INFO GRID */
    .order-info { display:grid; grid-template-columns:1fr 1fr; gap:14px; background:var(--grey-50); border:1px solid var(--grey-100); border-radius:var(--r-lg); padding:20px; margin-bottom:28px; }
    .info-item { text-align:left; }
    .info-item label { display:block; font-size:.72rem; font-weight:600; color:var(--grey-500); text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px; }
    .info-item p { font-size:1rem; font-weight:700; color:var(--black); }
    .info-item.full { grid-column:1/-1; }
    .info-amount { color:var(--yellow-deeper) !important; font-size:1.15rem !important; }

    /* CTA BUTTONS */
    .ty-btns { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-bottom:28px; }

    /* TRACKING */
    .tracking-panel { background:var(--grey-50); border:1px solid var(--grey-100); border-radius:var(--r-lg); padding:22px; text-align:left; display:none; }
    .tracking-panel h4 { font-size:.95rem; font-weight:700; color:var(--black); margin-bottom:18px; display:flex; align-items:center; gap:8px; }
    .timeline { display:flex; flex-direction:column; gap:0; }
    .tl-item  { display:flex; align-items:flex-start; gap:14px; position:relative; padding-bottom:20px; }
    .tl-item:last-child { padding-bottom:0; }
    .tl-item:not(:last-child)::before { content:''; position:absolute; left:14px; top:30px; width:2px; bottom:0; background:var(--grey-200); }
    .tl-dot { width:30px; height:30px; border-radius:50%; border:2px solid var(--grey-300); background:var(--white); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:.78rem; transition:all .3s; }
    .tl-dot.done   { background:var(--success); border-color:var(--success); color:var(--white); }
    .tl-dot.active { background:var(--yellow); border-color:var(--yellow); color:var(--black); animation:pulse 1.5s ease infinite; }
    @keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.1)}}
    .tl-content { flex:1; }
    .tl-label { font-size:.88rem; font-weight:700; color:var(--black); }
    .tl-sub   { font-size:.76rem; color:var(--grey-500); margin-top:2px; }

    /* CONFETTI */
    .confetti-wrap { position:fixed; inset:0; pointer-events:none; z-index:9999; overflow:hidden; }
    .confetti-piece { position:absolute; width:10px; height:10px; border-radius:2px; opacity:0; animation:confettiFall 3s ease forwards; }
    @keyframes confettiFall {
      0%   { transform:translateY(-20px) rotate(0deg); opacity:1; }
      100% { transform:translateY(100vh) rotate(720deg); opacity:0; }
    }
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
  <a href="menu.php" class="nav-login-btn"><i class="fa-solid fa-utensils"></i> Menu</a>
</nav>

<!-- CONFETTI -->
<div class="confetti-wrap" id="confettiWrap"></div>

<div class="ty-page">
  <div class="success-card">

    <div class="check-ring">
      <i class="fa-solid fa-check"></i>
    </div>

    <h1 class="ty-title">Order Confirmed! 🎉</h1>
    <p class="ty-subtitle">Your delicious food is being prepared with love.</p>

    <div class="order-info">
      <div class="info-item">
        <label>Order ID</label>
        <p id="orderIdDisplay">—</p>
      </div>
      <div class="info-item">
        <label>Total Amount</label>
        <p class="info-amount" id="orderTotalDisplay">₹0</p>
      </div>
      <div class="info-item full">
        <label>Payment Method</label>
        <p id="paymentDisplay">—</p>
      </div>
    </div>

    <div class="ty-btns">
      <button class="btn btn-primary" onclick="toggleTracking()">
        <i class="fa-solid fa-location-dot"></i> Track Order
      </button>
      <button class="btn btn-outline" onclick="orderMore()">
        <i class="fa-solid fa-plus"></i> Order More
      </button>
    </div>

    <!-- TRACKING PANEL -->
    <div class="tracking-panel" id="trackingPanel">
      <h4><i class="fa-solid fa-clock-rotate-left" style="color:var(--yellow-deeper)"></i> Live Order Status</h4>
      <div class="timeline" id="trackingTimeline">
        <div style="text-align:center;padding:16px;color:var(--grey-500);font-size:.85rem"><i class="fa-solid fa-spinner fa-spin"></i> Loading status…</div>
      </div>
    </div>
  </div>
</div>

<script>
// NAV SCROLL
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>10));

// ORDER INFO
const currentOrderId  = localStorage.getItem('orderId')  || 'ORD'+Date.now();
const orderTotal      = parseFloat(localStorage.getItem('orderTotal')) || 0;
const paymentMethod   = localStorage.getItem('paymentMethod') || 'COD';

document.getElementById('orderIdDisplay').textContent    = currentOrderId;
document.getElementById('orderTotalDisplay').textContent = '₹'+orderTotal.toLocaleString('en-IN');
document.getElementById('paymentDisplay').textContent    = paymentMethod === 'COD' ? '💵 Cash on Delivery' : '📱 UPI / QR Code';

// CONFETTI
function launchConfetti() {
  const colours=['#FFC107','#FF8F00','#16A34A','#DC2626','#3B82F6','#8B5CF6'];
  const wrap=document.getElementById('confettiWrap');
  for(let i=0;i<60;i++){
    const el=document.createElement('div');
    el.className='confetti-piece';
    el.style.left=Math.random()*100+'%';
    el.style.animationDelay=Math.random()*2+'s';
    el.style.background=colours[Math.floor(Math.random()*colours.length)];
    el.style.width=(Math.random()*10+6)+'px';
    el.style.height=(Math.random()*10+6)+'px';
    el.style.borderRadius=Math.random()>0.5?'50%':'2px';
    wrap.appendChild(el);
  }
  setTimeout(()=>wrap.innerHTML='',5000);
}
launchConfetti();

// TRACKING
let trackingOpen=false, trackingInterval=null;

function toggleTracking(){
  const panel=document.getElementById('trackingPanel');
  if(!trackingOpen){
    panel.style.display='block';
    trackingOpen=true;
    fetchTracking();
    trackingInterval=setInterval(fetchTracking,5000);
  } else {
    panel.style.display='none';
    trackingOpen=false;
    clearInterval(trackingInterval);
  }
}

const steps=[
  {key:'received',     icon:'fa-inbox',         label:'Order Received',    sub:'We got your order!'},
  {key:'preparing',    icon:'fa-fire-burner',    label:'Preparing',         sub:'Our chefs are cooking your meal'},
  {key:'ready',        icon:'fa-check-double',   label:'Ready',             sub:'Your food is ready!'},
  {key:'out-for-delivery', icon:'fa-motorcycle', label:'Out for Delivery',  sub:'On the way to you'},
  {key:'delivered',    icon:'fa-house-circle-check', label:'Delivered',     sub:'Enjoy your meal! 😋'},
];

function fetchTracking(){
  fetch('track_order.php?order_id='+encodeURIComponent(currentOrderId))
    .then(r=>r.json())
    .then(data=>{
      const tl=document.getElementById('trackingTimeline');
      if(data.success){
        const status=data.order.status;
        const activeIdx=steps.findIndex(s=>s.key===status);
        tl.innerHTML=steps.map((s,i)=>{
          const isDone=i<activeIdx, isActive=i===activeIdx;
          return `<div class="tl-item">
            <div class="tl-dot ${isDone?'done':isActive?'active':''}">
              ${isDone?'<i class="fa-solid fa-check"></i>':`<i class="fa-solid ${s.icon}"></i>`}
            </div>
            <div class="tl-content">
              <div class="tl-label" style="color:${isActive?'var(--yellow-deeper)':isDone?'var(--success)':'var(--grey-500)'}">${s.label}</div>
              ${isActive?`<div class="tl-sub">${s.sub}</div>`:''}
            </div>
          </div>`;
        }).join('');
      } else {
        tl.innerHTML='<p style="font-size:.85rem;color:var(--grey-500);text-align:center;padding:16px">'+data.message+'</p>';
      }
    })
    .catch(()=>{ document.getElementById('trackingTimeline').innerHTML='<p style="font-size:.85rem;color:var(--error);text-align:center;padding:16px">Could not fetch order status.</p>'; });
}

function orderMore(){
  BFCAlert.confirm(
    'Start a New Order?',
    'Your current cart will be cleared. Are you sure?',
    {confirmText:'Yes, Start Fresh', cancelText:'Keep Cart', danger:false}
  ).then(function(ok){ if(ok){ localStorage.removeItem('cart'); window.location.href='menu.php'; } });
}
</script>
<script src="bfc-alerts.js"></script>
<script src="theme.js"></script>
</body>
</html>
