<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';
$userName   = htmlspecialchars($_SESSION['user_name'] ?? 'User');
$userInitial = strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Menu | BFC Hotel – Biryani, Shawarma & More</title>
  <meta name="description" content="Explore BFC Hotel's full menu. Filter by Veg/Non-Veg, category, and price. Fresh starters, shawarma, fried rice, noodles and more!">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <script>(function(){var t=localStorage.getItem('bfc-theme');if(t)document.documentElement.setAttribute('data-theme',t);else if(window.matchMedia('(prefers-color-scheme: dark)').matches)document.documentElement.setAttribute('data-theme','dark');})();</script>
  <link rel="stylesheet" href="styles.css">
  <style>
    body { padding-top: var(--nav-h); background:var(--bg-page); color:var(--text-primary); height:100vh; overflow:hidden; display:flex; flex-direction:column; }
    .menu-page-body { display:flex; flex-direction:column; flex:1; overflow:hidden; }

    /* OFFER PAGE BANNER */
    #offerPageBanner { display:none; position:sticky; top:var(--nav-h); z-index:999; background:linear-gradient(90deg,#1a1a2e,#16213e); border-bottom:2px solid rgba(255,193,7,.35); padding:11px 5%; animation:slideDownBanner .4s ease; }
    @keyframes slideDownBanner { from{transform:translateY(-100%);opacity:0} to{transform:translateY(0);opacity:1} }
    .offer-banner-inner { max-width:900px; margin:0 auto; display:flex; align-items:center; justify-content:space-between; gap:12px; }
    .offer-banner-left { display:flex; align-items:center; gap:12px; }
    .offer-badge-tag { background:var(--yellow); color:var(--black); font-weight:800; font-size:1rem; padding:5px 13px; border-radius:var(--r-sm); white-space:nowrap; }
    .offer-banner-text h4 { font-size:.9rem; font-weight:600; color:#fff; margin:0 0 2px; }
    .offer-banner-text p  { font-size:.72rem; color:rgba(255,255,255,.5); margin:0; }
    .offer-timer { display:flex; align-items:center; gap:5px; font-size:.72rem; color:#4ade80; font-weight:600; white-space:nowrap; }
    #offerClosebtn { background:none; border:none; color:rgba(255,255,255,.4); font-size:1rem; cursor:pointer; padding:4px; }
    #offerClosebtn:hover { color:#fff; }

    /* FILTER BAR — always pinned below nav, not sticky */
    .filter-bar { flex-shrink:0; position:relative; z-index:500; background:var(--bg-nav); backdrop-filter:blur(10px); border-bottom:1px solid var(--border-color); padding:10px 5%; box-shadow:var(--shadow-xs); transition:background var(--t-slow); }
    .filter-inner { max-width:1300px; margin:0 auto; display:flex; flex-wrap:wrap; align-items:center; gap:10px; }

    .type-tabs { display:flex; gap:4px; background:var(--grey-100); border-radius:var(--r-pill); padding:3px; }
    .type-tab { background:transparent; border:none; padding:8px 18px; border-radius:var(--r-pill); font-weight:600; font-size:.82rem; cursor:pointer; color:var(--text-secondary); transition:all var(--t) var(--ease); font-family:var(--font); }
    .type-tab.active { background:var(--bg-card); color:var(--text-primary); box-shadow:var(--shadow-xs); }
    .type-tab.veg-tab.active   { color:var(--veg); }
    .type-tab.nonveg-tab.active { color:var(--nonveg); }

    .filter-select { padding:8px 12px; border:1.5px solid var(--border-color); border-radius:var(--r-pill); font-size:.82rem; color:var(--text-secondary); background:var(--bg-card); cursor:pointer; font-family:var(--font); outline:none; min-width:140px; transition:border-color var(--t); }
    .filter-select:focus { border-color:var(--yellow); }

    .search-wrap { position:relative; flex:1; min-width:160px; max-width:280px; }
    .search-wrap i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:.86rem; }
    .search-input { width:100%; padding:8px 14px 8px 34px; border:1.5px solid var(--border-color); border-radius:var(--r-pill); font-size:.82rem; outline:none; font-family:var(--font); color:var(--text-primary); background:var(--bg-input); transition:border-color var(--t); }
    .search-input:focus { border-color:var(--yellow); }

    /* MENU GRID — this area scrolls independently */
    .menu-wrap { flex:1; overflow-y:auto; padding:22px 5% 80px; scroll-behavior:smooth; }
    .menu-wrap::-webkit-scrollbar { width:5px; }
    .menu-wrap::-webkit-scrollbar-thumb { background:var(--yellow); border-radius:4px; opacity:.5; }
    .menu-wrap::-webkit-scrollbar-track { background:transparent; }
    .menu-grid { max-width:1300px; margin:0 auto; display:grid; grid-template-columns:repeat(auto-fill,minmax(230px,1fr)); gap:18px; }
    .empty-state { grid-column:1/-1; text-align:center; padding:60px 20px; color:var(--text-muted); }
    .empty-state i { font-size:3rem; margin-bottom:14px; color:var(--grey-300); display:block; }
    .empty-state p { font-size:1rem; color:var(--text-secondary); }
    /* Skeleton */
    .sk-card { background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--r-lg); overflow:hidden; }
    .sk-img  { height:185px; }
    .sk-body { padding:14px; }
    .sk-line { height:12px; margin-bottom:10px; border-radius:4px; }
    .sk-line.short { width:60%; }

    @media(max-width:600px){ .filter-inner{gap:8px} .search-wrap{max-width:100%;min-width:100%} .filter-select{min-width:130px} }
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
    <li><a href="menu.php" class="active">Menu</a></li>
  </ul>
  <a href="cart.php" class="nav-cart-link">
    <i class="fa-solid fa-cart-shopping"></i> Cart
    <span class="nav-cart-badge" id="cartCount">0</span>
  </a>
  <?php if(isset($_SESSION['user_id'])): ?>
  <div class="nav-user-wrap">
    <button class="nav-user-btn" id="userMenuBtn">
      <span class="nav-user-avatar"><?= $userInitial ?></span>
      <?= $userName ?>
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
    <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
    <?php if(isset($_SESSION['user_id'])): ?>
    <a href="logout.php" style="color:var(--error)"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    <?php else: ?>
    <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login / Sign Up</a>
    <?php endif; ?>
  </nav>
</div>

<!-- OFFER BANNER -->
<div id="offerPageBanner">
  <div class="offer-banner-inner">
    <div class="offer-banner-left">
      <div class="offer-badge-tag" id="offerBadgeText">25% OFF</div>
      <div class="offer-banner-text">
        <h4 id="offerBannerTitle">Special Offer</h4>
        <p id="offerBannerDesc">Add items to cart and enjoy your discount</p>
      </div>
    </div>
    <div class="offer-timer" id="offerTimer"></div>
    <button id="offerClosebtn" onclick="document.getElementById('offerPageBanner').style.display='none'">✕</button>
  </div>
</div>

<!-- MENU PAGE BODY (flex column: filter stays fixed, grid scrolls) -->
<div class="menu-page-body">

<!-- FILTER BAR -->
<div class="filter-bar">
  <div class="filter-inner">
    <div class="type-tabs">
      <button class="type-tab active" data-type="all"     onclick="setTypeFilter('all',this)">All</button>
      <button class="type-tab veg-tab"   data-type="veg"    onclick="setTypeFilter('veg',this)">🥬 Veg</button>
      <button class="type-tab nonveg-tab" data-type="nonveg" onclick="setTypeFilter('nonveg',this)">🍗 Non-Veg</button>
    </div>
    <select id="categoryFilter" class="filter-select" onchange="applyFilters()">
      <option value="all">All Categories</option>
      <option value="starters">Starters</option>
      <option value="shawarma">Shawarma</option>
      <option value="fried rice">Fried Rice</option>
      <option value="noodles">Noodles</option>
      <option value="extras">Extras</option>
    </select>
    <select id="priceSort" class="filter-select" onchange="applyFilters()">
      <option value="default">Sort by Price</option>
      <option value="low-high">Low to High</option>
      <option value="high-low">High to Low</option>
    </select>
    <div class="search-wrap">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" class="search-input" id="searchInput" placeholder="Search dishes…" oninput="applyFilters()">
    </div>
  </div>
</div>

<!-- MENU GRID -->
<div class="menu-wrap">
  <div class="menu-grid" id="menuGrid">
    <!-- Skeleton loading cards -->
    <div class="sk-card"><div class="sk-img skeleton"></div><div class="sk-body"><div class="sk-line skeleton"></div><div class="sk-line skeleton short"></div></div><div class="sk-footer"><div class="sk-price skeleton"></div><div class="sk-btn skeleton"></div></div></div>
    <div class="sk-card"><div class="sk-img skeleton"></div><div class="sk-body"><div class="sk-line skeleton"></div><div class="sk-line skeleton short"></div></div><div class="sk-footer"><div class="sk-price skeleton"></div><div class="sk-btn skeleton"></div></div></div>
    <div class="sk-card"><div class="sk-img skeleton"></div><div class="sk-body"><div class="sk-line skeleton"></div><div class="sk-line skeleton short"></div></div><div class="sk-footer"><div class="sk-price skeleton"></div><div class="sk-btn skeleton"></div></div></div>
    <div class="sk-card"><div class="sk-img skeleton"></div><div class="sk-body"><div class="sk-line skeleton"></div><div class="sk-line skeleton short"></div></div><div class="sk-footer"><div class="sk-price skeleton"></div><div class="sk-btn skeleton"></div></div></div>
    <div class="sk-card"><div class="sk-img skeleton"></div><div class="sk-body"><div class="sk-line skeleton"></div><div class="sk-line skeleton short"></div></div><div class="sk-footer"><div class="sk-price skeleton"></div><div class="sk-btn skeleton"></div></div></div>
    <div class="sk-card"><div class="sk-img skeleton"></div><div class="sk-body"><div class="sk-line skeleton"></div><div class="sk-line skeleton short"></div></div><div class="sk-footer"><div class="sk-price skeleton"></div><div class="sk-btn skeleton"></div></div></div>
  </div>
</div>
</div>

</div><!-- /menu-page-body -->

<!-- FLOAT CART -->
<button class="float-cart" onclick="window.location.href='cart.php'">
  <span class="float-cart-badge" id="floatCartBadge">0</span>
  <i class="fa-solid fa-cart-shopping"></i>
</button>

<script>
// NAVBAR SCROLL
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>10));

// DRAWER
const hamburger=document.getElementById('hamburgerBtn'),drawer=document.getElementById('mobileDrawer'),overlay=document.getElementById('drawerOverlay'),drawerClose=document.getElementById('drawerClose');
function openDrawer(){drawer.classList.add('open');overlay.classList.add('open');document.body.style.overflow='hidden';}
function closeDrawer(){drawer.classList.remove('open');overlay.classList.remove('open');document.body.style.overflow='';}
hamburger.addEventListener('click',openDrawer);drawerClose.addEventListener('click',closeDrawer);overlay.addEventListener('click',closeDrawer);

// USER DROPDOWN
const userMenuBtn=document.getElementById('userMenuBtn');
if(userMenuBtn){
  userMenuBtn.addEventListener('click',function(e){e.stopPropagation();document.getElementById('userDropdown').classList.toggle('open');});
  document.addEventListener('click',()=>document.getElementById('userDropdown')?.classList.remove('open'));
}

// CART COUNT
function updateCartCount(){
  const cart=JSON.parse(localStorage.getItem('cart'))||[];
  const count=cart.reduce((s,i)=>s+i.qty,0);
  document.getElementById('cartCount').textContent=count;
  document.getElementById('floatCartBadge').textContent=count;
}

// MENU DATA + FALLBACK
let allMenuItems=[], currentTypeFilter='all';
const fallbackData=[
  {id:1,name:"Quarter Thanthoori",price:130,type:"nonveg",category:"starters",image:"images/food1.jpg"},
  {id:2,name:"Half Thanthoori",price:220,type:"nonveg",category:"starters",image:"images/food2.jpg"},
  {id:3,name:"Full Thanthoori",price:420,type:"nonveg",category:"starters",image:"images/food3.jpg"},
  {id:4,name:"Barbeque Chicken Tikka",price:140,type:"nonveg",category:"starters",image:"images/food4.jpg"},
  {id:5,name:"Puthina Chicken Tikka",price:150,type:"nonveg",category:"starters",image:"images/food5.jpg"},
  {id:6,name:"Chicken Shawarma",price:70,type:"nonveg",category:"shawarma",image:"images/food6.jpg"},
  {id:7,name:"Burger Chicken Shawarma",price:50,type:"nonveg",category:"shawarma",image:"images/food7.jpg"},
  {id:8,name:"Barbeque Shawarma",price:80,type:"nonveg",category:"shawarma",image:"images/food8.jpg"},
  {id:9,name:"Fried Rice (Veg)",price:80,type:"veg",category:"fried rice",image:"images/food9.jpg"},
  {id:10,name:"Fried Rice (Non-Veg)",price:90,type:"nonveg",category:"fried rice",image:"images/food10.jpg"},
  {id:11,name:"Egg Fried Rice",price:90,type:"nonveg",category:"fried rice",image:"images/food1.jpg"},
  {id:12,name:"Fried Noodles (Veg)",price:80,type:"veg",category:"noodles",image:"images/food6.jpg"},
  {id:13,name:"Fried Noodles (Non-Veg)",price:90,type:"nonveg",category:"noodles",image:"images/food7.jpg"},
  {id:14,name:"Egg Noodles",price:90,type:"nonveg",category:"noodles",image:"images/food8.jpg"},
  {id:15,name:"Kuboos",price:15,type:"veg",category:"extras",image:"images/food11.jpg"},
  {id:16,name:"Mayo",price:10,type:"veg",category:"extras",image:"images/food12.jpg"}
];

function loadMenu(){
  fetch('fetch_menu.php')
    .then(r=>r.json())
    .then(data=>{
      if(Array.isArray(data)&&data.length>0){
        allMenuItems=data.map(item=>({id:item.id,name:item.name,price:Number(item.price),type:(item.type||item.category_type||'veg').toLowerCase().replace(/[^a-z]/g,''),category:(item.category||'all').toLowerCase().replace(/[^a-z]/g,''),image:item.image}));
      } else if(data.menu&&Array.isArray(data.menu)&&data.menu.length>0){
        allMenuItems=data.menu.map(item=>({id:item.id,name:item.name,price:Number(item.price),type:(item.type||item.category_type||'veg').toLowerCase().replace(/[^a-z]/g,''),category:(item.category||'all').toLowerCase().replace(/[^a-z]/g,''),image:item.image}));
      } else { allMenuItems=fallbackData; }
      applyFilters();
    })
    .catch(()=>{ allMenuItems=fallbackData; applyFilters(); });
}

function renderMenu(items){
  const grid=document.getElementById('menuGrid');
  if(!items.length){ grid.innerHTML='<div class="empty-state"><i class="fa-solid fa-bowl-food"></i><p>No dishes found. Try a different filter.</p></div>'; return; }
  grid.innerHTML=items.map((item,idx)=>{
    const img=item.image||'images/placeholder.jpg';
    const isDot=item.type==='veg'?'<span class="veg-dot"></span>':'<span class="nonveg-dot"></span>';
    const label=item.type==='veg'?'<span style="color:var(--veg);font-weight:600">Veg</span>':'<span style="color:var(--nonveg);font-weight:600">Non-Veg</span>';
    const delay=Math.min(idx*0.04,0.4);
    return `<div class="food-card reveal-card" style="animation-delay:${delay}s" data-id="${item.id}">
      <div class="food-card-img-wrap">
        <img class="food-card-img" src="${img}" alt="${item.name}" onerror="this.src='images/placeholder.jpg'">
        <span class="food-card-badge">${isDot} ${label}</span>
      </div>
      <div class="food-card-body">
        <div class="food-card-name">${item.name}</div>
        <div class="food-card-cat">${item.category}</div>
        <div class="food-card-footer">
          <span class="food-price">₹${item.price}</span>
          <button class="add-btn" id="addbtn-${item.id}" onclick="addToCartAnimated(${item.id},'${item.name.replace(/'/g,"\\'")}',${item.price},'${img}')">+ Add</button>
        </div>
      </div>
    </div>`;
  }).join('');
  applyCartUI();
}

/* Add-to-cart with brief success flash (visual only, no logic change) */
function addToCartAnimated(id,name,price,image){
  const btn=document.getElementById('addbtn-'+id);
  if(btn){
    btn.textContent='✓ Added!';
    btn.classList.add('add-success');
    setTimeout(()=>addToCart(id,name,price,image),280);
  } else {
    addToCart(id,name,price,image);
  }
}

function setTypeFilter(type, el){
  currentTypeFilter=type;
  document.querySelectorAll('.type-tab').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');
  applyFilters();
}

function applyFilters(){
  const search=document.getElementById('searchInput').value.toLowerCase();
  const cat=document.getElementById('categoryFilter').value;
  const sort=document.getElementById('priceSort').value;
  let items=[...allMenuItems];
  if(currentTypeFilter!=='all') items=items.filter(i=>i.type.replace(/[^a-z]/g,'')===currentTypeFilter);
  if(cat!=='all') items=items.filter(i=>(i.category||'').toLowerCase()===cat);
  if(search) items=items.filter(i=>i.name.toLowerCase().includes(search));
  if(sort==='low-high') items.sort((a,b)=>a.price-b.price);
  else if(sort==='high-low') items.sort((a,b)=>b.price-a.price);
  renderMenu(items);
}

// CART LOGIC
const isLoggedIn = <?php echo $isLoggedIn; ?>;

function addToCart(id, name, price, image) {
  if(!isLoggedIn){ BFCAlert.loginRequired('Please login to add items to your cart.'); return; }
  if(typeof enforceServiceable==='function'&&!enforceServiceable()) return;
  let cart=JSON.parse(localStorage.getItem('cart'))||[];
  let existing=cart.find(i=>i.id==id);
  if(existing){ existing.qty+=1; } else { cart.push({id,name,price,image,qty:1}); }
  localStorage.setItem('cart',JSON.stringify(cart));
  updateCartCount();
  applyCartUI();
  showToast(name+' added! 🛒');
}

function applyCartUI(){
  const cart=JSON.parse(localStorage.getItem('cart'))||[];
  document.querySelectorAll('.food-card[data-id]').forEach(card=>{
    const id=parseInt(card.dataset.id);
    const item=cart.find(i=>i.id==id);
    const btn=card.querySelector('.add-btn');
    if(!btn) return;
    if(item){
      btn.outerHTML=`<div class="qty-stepper"><button class="qty-btn" onclick="changeQty(${id},-1)">−</button><span class="qty-num">${item.qty}</span><button class="qty-btn" onclick="changeQty(${id},1)">+</button></div>`;
    }
  });
}

function changeQty(id, delta){
  if(!isLoggedIn){ window.location.href='login.php'; return; }
  let cart=JSON.parse(localStorage.getItem('cart'))||[];
  let idx=cart.findIndex(i=>i.id==id);
  if(idx===-1) return;
  cart[idx].qty+=delta;
  if(cart[idx].qty<=0) cart.splice(idx,1);
  localStorage.setItem('cart',JSON.stringify(cart));
  updateCartCount();
  applyCartUI();
}

function onLocationUpdated(){ updateCartCount(); }

function showToast(msg){
  let t=document.getElementById('bfcToast');
  if(!t){t=document.createElement('div');t.id='bfcToast';t.style.cssText='position:fixed;bottom:90px;left:50%;transform:translateX(-50%);background:#1A1A1A;color:#fff;padding:11px 20px;border-radius:50px;font-size:.82rem;font-weight:600;z-index:9999;opacity:0;transition:opacity .3s;box-shadow:0 4px 20px rgba(0,0,0,.2);white-space:nowrap';document.body.appendChild(t);}
  t.textContent=msg;t.style.opacity='1';clearTimeout(t._t);t._t=setTimeout(()=>t.style.opacity='0',2200);
}

loadMenu();
updateCartCount();
</script>
<script src="bfc-alerts.js"></script>
<script src="loader.js"></script>
<script src="theme.js"></script>

<script>
// Offer banner from URL param
(function(){
  var params=new URLSearchParams(window.location.search), offerId=params.get('offer');
  if(!offerId) return;
  fetch('offer_fetch.php').then(r=>r.json()).then(offers=>{
    var offer=offers.find(o=>String(o.id)===String(offerId));
    if(!offer||offer.is_active==0) return;
    document.getElementById('offerBadgeText').textContent=offer.discount_percentage?offer.discount_percentage+'% OFF':'Special Offer';
    document.getElementById('offerBannerTitle').textContent=offer.title||'Special Offer';
    document.getElementById('offerBannerDesc').textContent=offer.description||'Enjoy this exclusive offer!';
    if(offer.end_date){
      var end=new Date(offer.end_date+'T23:59:59');
      function tick(){var now=new Date(),diff=end-now;if(diff<=0){document.getElementById('offerTimer').textContent='Offer ended';return;}var d=Math.floor(diff/86400000),h=Math.floor((diff%86400000)/3600000),m=Math.floor((diff%3600000)/60000),s=Math.floor((diff%60000)/1000);var p=[];if(d>0)p.push(d+'d');p.push((h<10?'0':'')+h+'h');p.push((m<10?'0':'')+m+'m');p.push((s<10?'0':'')+s+'s');document.getElementById('offerTimer').innerHTML='⏱ '+p.join(' ')+' left';}
      tick();setInterval(tick,1000);
    }
    document.getElementById('offerPageBanner').style.display='block';
  }).catch(()=>{});
})();
</script>
<script src="location_manager.js"></script>
</body>
</html>