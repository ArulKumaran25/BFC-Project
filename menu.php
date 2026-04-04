<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu | BFC Hotel</title>

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600;800&display=swap"
        rel="stylesheet">

    <!-- ICONS & ANIMATIONS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0f2a44;
            --secondary: #123c63;
            --accent: #d4af37;
            /* Gold */
            --accent-light: #f1c94b;
            --text-light: #f8fafc;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-hover: rgba(255, 255, 255, 0.15);
            --shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top left, var(--secondary), var(--primary));
            color: var(--text-light);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--primary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 5px;
        }

        /* PARTICLES */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            background-image:
                radial-gradient(2px 2px at 20px 30px, var(--accent), transparent),
                radial-gradient(2px 2px at 100px 80px, var(--accent-light), transparent);
            background-size: 500px 500px;
            opacity: 0.6;
            animation: stars 60s linear infinite;
        }

        @keyframes stars {
            to {
                background-position: 0 1000px;
            }
        }

        /* HEADER */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            height: 90px;
            background: rgba(15, 42, 68, 0.9);
            backdrop-filter: blur(15px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 1000;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }

        .logo img {
            height: 75px;
            width: auto;
            filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.6));
            transition: transform 0.3s ease;
        }

        .logo img:hover {
            transform: scale(1.1) rotate(5deg);
        }

        .logo span {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            background: linear-gradient(45deg, var(--accent), #fff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        nav a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            margin-left: 2rem;
            font-weight: 500;
            position: relative;
            transition: 0.3s;
        }

        nav a:hover {
            color: var(--accent);
        }

        /* HERO */
        .page-header {
            padding: 120px 20px 40px;
            text-align: center;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 10px;
        }

        .page-header p {
            opacity: 0.8;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        /* CONTROLS */
        .controls {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
            padding: 0 20px;
        }

        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            align-items: center;
        }

        .filter-btn {
            padding: 10px 25px;
            border: 1px solid var(--glass-hover);
            background: var(--glass);
            color: #fff;
            border-radius: 30px;
            cursor: pointer;
            backdrop-filter: blur(5px);
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--accent);
            color: var(--primary);
            border-color: var(--accent);
            font-weight: 600;
        }

        .select-control {
            padding: 10px 20px;
            border-radius: 30px;
            border: 1px solid var(--glass-hover);
            background: var(--glass);
            color: #fff;
            backdrop-filter: blur(5px);
            font-size: 0.9rem;
        }

        .search-box {
            position: relative;
            width: 100%;
            max-width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 20px;
            padding-right: 40px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-hover);
            border-radius: 30px;
            color: #fff;
            outline: none;
            transition: 0.3s;
        }

        .search-box input:focus {
            border-color: var(--accent);
            background: rgba(0, 0, 0, 0.5);
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
            opacity: 0.7;
        }

        /* GRID */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 20px 8%;
            padding-bottom: 100px;
        }

        .card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 20px;
            transition: 0.4s;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            background: var(--glass-hover);
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            border-color: rgba(212, 175, 55, 0.3);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 1.3rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .card .meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .card .price {
            color: var(--accent);
            font-size: 1.3rem;
            font-weight: 800;
        }

        .card .type {
            font-size: 0.8rem;
            padding: 3px 10px;
            border-radius: 10px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .type.veg {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }

        .type.nonveg {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
        }

        .add-btn {
            margin-top: auto;
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1px solid var(--accent);
            color: var(--accent);
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: var(--accent);
            color: var(--primary);
        }

        /* FLOAT CART */
        .float-cart {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            background: linear-gradient(45deg, var(--accent), var(--accent-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.8rem;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);
            cursor: pointer;
            z-index: 900;
            transition: 0.3s;
        }

        .float-cart:hover {
            transform: scale(1.1);
        }

        @media(max-width: 600px) {
            .page-header h1 {
                font-size: 2.2rem;
            }

            .controls {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                max-width: 100%;
            }
        }

    /* ── OFFER PAGE BANNER ── */
    #offerPageBanner {
      display: none;
      position: sticky;
      top: 0;
      z-index: 999;
      background: linear-gradient(90deg, #0d2b1f 0%, #0f2a44 100%);
      border-bottom: 2px solid rgba(212,175,55,0.4);
      padding: 12px 20px;
      animation: offerSlideDown 0.4s ease;
    }
    @keyframes offerSlideDown {
      from { transform: translateY(-100%); opacity: 0; }
      to   { transform: translateY(0);     opacity: 1; }
    }
    .offer-banner-inner {
      max-width: 800px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .offer-banner-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .offer-badge {
      background: var(--accent);
      color: #0f2a44;
      font-weight: 800;
      font-size: 1.1rem;
      padding: 6px 14px;
      border-radius: 8px;
      white-space: nowrap;
      font-family: 'Playfair Display', serif;
    }
    .offer-banner-text h4 {
      font-size: 0.95rem;
      font-weight: 600;
      color: #fff;
      margin: 0 0 2px;
    }
    .offer-banner-text p {
      font-size: 0.75rem;
      color: rgba(255,255,255,0.55);
      margin: 0;
    }
    .offer-timer {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.75rem;
      color: #4ade80;
      font-weight: 600;
      white-space: nowrap;
    }
    #offerClosebtn {
      background: none;
      border: none;
      color: rgba(255,255,255,0.4);
      font-size: 1.1rem;
      cursor: pointer;
      padding: 4px;
      line-height: 1;
      transition: color 0.2s;
    }
    #offerClosebtn:hover { color: #fff; }
    </style>
</head>

<body>
  <!-- OFFER PAGE BANNER (shown when ?offer=id in URL) -->
  <div id="offerPageBanner">
    <div class="offer-banner-inner">
      <div class="offer-banner-left">
        <div class="offer-badge" id="offerBadgeText">25% OFF</div>
        <div class="offer-banner-text">
          <h4 id="offerBannerTitle">Special Offer</h4>
          <p id="offerBannerDesc">Add items to cart and enjoy your discount</p>
        </div>
      </div>
      <div class="offer-timer" id="offerTimer"></div>
      <button id="offerClosebtn" onclick="document.getElementById('offerPageBanner').style.display='none'" title="Close">✕</button>
    </div>
  </div>


    <div class="particles"></div>

    <!-- HEADER -->
    <header>
        <a href="index.html" class="logo">
            <img src="images/logo.png" alt="BFC Hotel Logo">
            <span>BFC Hotel</span>
        </a>
        <nav>
            <a href="index.html">Home</a>
            <a href="cart.php" style="display:inline-flex;align-items:center;gap:5px;">
                Cart <span id="cartCount"
                    style="background:var(--accent);color:var(--primary);padding:2px 6px;border-radius:10px;font-size:0.7rem;">0</span>
            </a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <div style="display:inline-block; margin-left:2rem; position:relative;" class="user-dropdown">
                    <a href="#" style="margin-left:0; color:var(--accent); display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-circle-user" style="font-size:1.2rem;"></i>
                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>
                    </a>
                    <div style="position:absolute; top:100%; right:0; background:var(--primary); padding:10px; border-radius:10px; border:1px solid var(--glass-border); margin-top:10px; display:none; flex-direction:column; gap:10px; min-width:120px;" class="dropdown-menu">
                        <a href="logout.php" style="margin:0; color:#ff6b6b;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                    </div>
                </div>
                <script>
                    document.querySelector('.user-dropdown > a').addEventListener('click', function(e) {
                        e.preventDefault();
                        var menu = this.nextElementSibling;
                        menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
                    });
                </script>
            <?php else: ?>
                <a href="login.php" style="color:var(--accent); margin-left:2rem;"><i class="fa-solid fa-user"></i> Login / Sign Up</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="page-header" data-aos="fade-down">
        <h1>Our Delicious Menu</h1>
        <p>Explore our wide range of authentic dishes, prepared with love and premium ingredients.</p>

        <div class="controls">
            <!-- Veg / Non-Veg buttons (same look) -->
            <div class="filter-group">
                <button class="filter-btn active" data-type="all" onclick="setTypeFilter('all', event)">All</button>
                <button class="filter-btn" data-type="veg" onclick="setTypeFilter('veg', event)">Veg</button>
                <button class="filter-btn" data-type="nonveg" onclick="setTypeFilter('nonveg', event)">Non-Veg</button>
            </div>

            <!-- Category dropdown (updated with DB categories) -->
            <select id="categoryFilter" class="select-control" onchange="applyFilters()">
                <option value="all">All Categories</option>
                <option value="starters">Starters</option>
                <option value="shawarma">Shawarma</option>
                <option value="fried rice">Fried Rice</option>
                <option value="noodles">Noodles</option>
                <option value="extras">Extras</option>
            </select>

            <!-- Price sorting -->
            <select id="priceSort" class="select-control" onchange="applyFilters()">
                <option value="default">Sort by Price</option>
                <option value="low-high">Low to High</option>
                <option value="high-low">High to Low</option>
            </select>

            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search dishes..." onkeyup="applyFilters()">
                <i class="fa-solid fa-search"></i>
            </div>
        </div>
    </div>

    <!-- MENU GRID -->
    <div class="menu-grid" id="menuGrid">
        <!-- JS Loaded Items -->
        <div style="grid-column: 1/-1; text-align:center; padding:40px;">
            <i class="fa-solid fa-spinner fa-spin" style="font-size:2rem; color:var(--accent);"></i>
            <p style="margin-top:10px;">Loading Menu...</p>
        </div>
    </div>

    <!-- FLOAT CART -->
    <div class="float-cart" onclick="window.location.href='cart.php'">
        <i class="fa-solid fa-cart-shopping"></i>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        let allMenuItems = [];
        let currentTypeFilter = 'all';

        // Updated fallback data with exact DB categories (matching INSERT statement)
        const fallbackData = [
            // Starters
            { id: 1, name: "Quarter Thanthoori", price: 130, type: "nonveg", category: "starters", image: "images/food1.jpg" },
            { id: 2, name: "Half Thanthoori", price: 220, type: "nonveg", category: "starters", image: "images/food2.jpg" },
            { id: 3, name: "Full Thanthoori", price: 420, type: "nonveg", category: "starters", image: "images/food3.jpg" },
            { id: 4, name: "Barbeque Chicken Tikka", price: 140, type: "nonveg", category: "starters", image: "images/food4.jpg" },
            { id: 5, name: "Puthina Chicken Tikka", price: 150, type: "nonveg", category: "starters", image: "images/food5.jpg" },
            // Shawarma
            { id: 6, name: "Chicken Shawarma", price: 70, type: "nonveg", category: "shawarma", image: "images/food6.jpg" },
            { id: 7, name: "Burger Chicken Shawarma", price: 50, type: "nonveg", category: "shawarma", image: "images/food7.jpg" },
            { id: 8, name: "Barbeque Shawarma", price: 80, type: "nonveg", category: "shawarma", image: "images/food8.jpg" },
            // Fried Rice
            { id: 9, name: "Fried Rice (Veg)", price: 80, type: "veg", category: "fried rice", image: "images/food9.jpg" },
            { id: 10, name: "Fried Rice (Non-Veg)", price: 90, type: "nonveg", category: "fried rice", image: "images/food10.jpg" },
            { id: 11, name: "Egg Fried Rice", price: 90, type: "nonveg", category: "fried rice", image: "images/food1.jpg" },
            // Noodles
            { id: 12, name: "Fried Noodles (Veg)", price: 80, type: "veg", category: "noodles", image: "images/food6.jpg" },
            { id: 13, name: "Fried Noodles (Non-Veg)", price: 90, type: "nonveg", category: "noodles", image: "images/food7.jpg" },
            { id: 14, name: "Egg Noodles", price: 90, type: "nonveg", category: "noodles", image: "images/food8.jpg" },
            // Extras
            { id: 15, name: "Kuboos", price: 15, type: "veg", category: "extras", image: "images/food11.jpg" },
            { id: 16, name: "Mayo", price: 10, type: "veg", category: "extras", image: "images/food12.jpg" }
        ];

        // LOAD MENU (DB + fallback) – images not touched
        function loadMenu() {
            fetch('fetch_menu.php')
                .then(r => r.json())
                .then(data => {
                    if (Array.isArray(data) && data.length > 0) {
                        allMenuItems = data.map(item => ({
                            id: item.id,
                            name: item.name,
                            price: Number(item.price),
                            // support both 'type' and 'category_type' style fields from DB
                            type: (item.type || item.category_type || 'veg').toLowerCase().replace(/[^a-z]/g, ''),
                            category: (item.category || 'all').toLowerCase().replace(/[^a-z]/g, ''),
                            image: item.image // whatever you stored, no change
                        }));
                    } else if (data.menu && Array.isArray(data.menu) && data.menu.length > 0) {
                        // if you return {success:true, menu:[...]}
                        allMenuItems = data.menu.map(item => ({
                            id: item.id,
                            name: item.name,
                            price: Number(item.price),
                            type: (item.type || item.category_type || 'veg').toLowerCase().replace(/[^a-z]/g, ''),
                            category: (item.category || 'all').toLowerCase().replace(/[^a-z]/g, ''),
                            image: item.image
                        }));
                    } else {
                        allMenuItems = fallbackData;
                    }
                    applyFilters();
                })
                .catch(err => {
                    console.warn("Backend unavailable, using fallback data.");
                    allMenuItems = fallbackData;
                    applyFilters();
                });
        }

        function renderMenu(items) {
            const grid = document.getElementById('menuGrid');
            grid.innerHTML = "";

            if (items.length === 0) {
                grid.innerHTML = `<div style="grid-column: 1/-1; text-align:center; opacity:0.7;">No items found.</div>`;
                return;
            }

            items.forEach((item, index) => {
                const div = document.createElement('div');
                div.className = 'card';
                div.setAttribute('data-aos', 'fade-up');

                // Use image as‑is; fallback only if missing / broken
                const img = item.image || 'images/placeholder.jpg';

                div.innerHTML = `
                    <img src="${img}" onerror="this.src='images/placeholder.jpg'">
                    <h3>${item.name}</h3>
                    <div class="meta">
                        <span class="price">₹${item.price}</span>
                        <span class="type ${item.type}">${item.type}</span>
                    </div>
                    <button class="add-btn" onclick="addToCart(${item.id}, '${item.name.replace(/'/g, "\\'")}', ${item.price}, '${img}')">
                        Add to Cart
                    </button>
                `;
                grid.appendChild(div);
            });

            // Re-apply cart UI after dynamic cards are rendered
            if (typeof applyCartUI === 'function') applyCartUI();
        }

        // TYPE FILTER (Veg / Non-Veg)
        function setTypeFilter(type, e) {
            currentTypeFilter = type;

            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            if (e && e.target) {
                e.target.classList.add('active');
            }

            applyFilters();
        }

        // MASTER FILTER (type + category + search + price sort)
        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const categoryVal = document.getElementById('categoryFilter').value;
            const sortVal = document.getElementById('priceSort').value;

            let items = [...allMenuItems];

            // Type (veg / nonveg / all)
            if (currentTypeFilter !== 'all') {
                items = items.filter(i =>
                    i.type.toLowerCase().replace(/[^a-z]/g, '') === currentTypeFilter
                );
            }

            // Category (starters, shawarma, fried rice, noodles, extras)
            if (categoryVal !== 'all') {
                items = items.filter(i => (i.category || '').toLowerCase() === categoryVal);
            }

            // Search
            if (searchTerm) {
                items = items.filter(i =>
                    i.name.toLowerCase().includes(searchTerm)
                );
            }

            // Price sort
            if (sortVal === 'low-high') {
                items.sort((a, b) => a.price - b.price);
            } else if (sortVal === 'high-low') {
                items.sort((a, b) => b.price - a.price);
            }

            renderMenu(items);
        }

        // CART LOGIC (Protected)
        const isLoggedIn = <?php echo $isLoggedIn; ?>;
        
        function addToCart(id, name, price, image) {
            if (!isLoggedIn) {
                alert("Please login to add items to your cart.");
                window.location.href = "login.php";
                return;
            }

            // ── SERVICEABILITY GATE ──
            if (typeof enforceServiceable === 'function' && !enforceServiceable()) {
                return; // location_manager.js will open the modal automatically
            }

            let cart = JSON.parse(localStorage.getItem('cart')) || [];

            let existingItem = cart.find(item => item.id == id);

            if (existingItem) {
                existingItem.qty += 1;
            } else {
                cart.push({ id: id, name: name, price: price, image: image, qty: 1 });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            alert(`${name} added to cart! 🛒`);
        }

        // Called by location_manager.js after location changes
        function onLocationUpdated() {
            updateCartCount();
        }

        function updateCartCount() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let count = cart.reduce((sum, item) => sum + item.qty, 0);
            document.getElementById('cartCount').innerText = count;
        }

        // INIT
        loadMenu();
        updateCartCount();

    </script>

  <script>
  // Show offer banner if ?offer=id is in URL
  (function() {
    var params = new URLSearchParams(window.location.search);
    var offerId = params.get('offer');
    if (!offerId) return;

    fetch('offer_fetch.php')
      .then(function(r) { return r.json(); })
      .then(function(offers) {
        var offer = offers.find(function(o) { return String(o.id) === String(offerId); });
        if (!offer) return;
        if (offer.is_active == 0) return;

        // Populate banner
        var discount = offer.discount_percentage;
        document.getElementById('offerBadgeText').textContent  = discount ? discount + '% OFF' : 'Special Offer';
        document.getElementById('offerBannerTitle').textContent = offer.title || 'Special Offer';
        document.getElementById('offerBannerDesc').textContent  = offer.description || 'Enjoy this exclusive offer on your order!';

        // Countdown timer till end_date
        if (offer.end_date) {
          var endDate = new Date(offer.end_date + 'T23:59:59');
          function updateTimer() {
            var now  = new Date();
            var diff = endDate - now;
            if (diff <= 0) {
              document.getElementById('offerTimer').textContent = 'Offer ended';
              return;
            }
            var d = Math.floor(diff / 86400000);
            var h = Math.floor((diff % 86400000) / 3600000);
            var m = Math.floor((diff % 3600000) / 60000);
            var s = Math.floor((diff % 60000) / 1000);
            var parts = [];
            if (d > 0) parts.push(d + 'd');
            parts.push((h < 10 ? '0' : '') + h + 'h');
            parts.push((m < 10 ? '0' : '') + m + 'm');
            parts.push((s < 10 ? '0' : '') + s + 's');
            document.getElementById('offerTimer').innerHTML = '⏱ ' + parts.join(' ') + ' left';
          }
          updateTimer();
          setInterval(updateTimer, 1000);
        }

        document.getElementById('offerPageBanner').style.display = 'block';
      })
      .catch(function() {});
  })();
  </script>

  <!-- Location Manager Script -->
  <script src="location_manager.js"></script>
</body>

</html>