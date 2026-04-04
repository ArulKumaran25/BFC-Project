<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | BFC Hotel</title>

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600;800&display=swap"
        rel="stylesheet">

    <!-- ICONS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #0f2a44;
            --secondary: #123c63;
            --accent: #d4af37;
            --accent-light: #f1c94b;
            --text-light: #f8fafc;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-hover: rgba(255, 255, 255, 0.15);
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
            padding-bottom: 120px;
        }

        header {
            height: 90px;
            padding: 0 40px;
            background: rgba(15, 42, 68, 0.95);
            backdrop-filter: blur(15px);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo img {
            height: 60px;
        }

        .logo span {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            background: linear-gradient(45deg, var(--accent), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
        }

        .back-btn {
            color: #fff;
            text-decoration: none;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .cart-item {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 15px;
        }

        .item-info {
            flex: 1;
        }

        .item-info h3 {
            margin-bottom: 5px;
        }

        .price {
            color: var(--accent);
            font-weight: 700;
        }

        .qty-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty-btn {
            background: var(--accent);
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
        }

        .remove-btn {
            background: red;
            color: white;
            border: none;
            padding: 8px;
            border-radius: 50%;
            cursor: pointer;
        }

        .empty-cart {
            text-align: center;
            margin-top: 60px;
            display: none;
        }

        .checkout-bar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 600px;
            background: var(--primary);
            padding: 15px 25px;
            border-radius: 50px;
            display: none;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--accent);
        }

        .checkout-btn {
            background: var(--accent);
            border: none;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>

<body>

<header>
    <a href="index.html" class="logo">
        <img src="images/logo.png" alt="Logo">
        <span>BFC Hotel</span>
    </a>
    <div style="display:flex; align-items:center; gap:20px;">
        <a href="menu.php" class="back-btn">← Continue Shopping</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <div style="position:relative;" class="user-dropdown">
                <a href="#" style="color:var(--accent); display:flex; align-items:center; gap:8px; text-decoration:none; font-weight:600;">
                    <i class="fa-solid fa-circle-user" style="font-size:1.2rem;"></i>
                    <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>
                </a>
                <div style="position:absolute; top:100%; right:0; background:var(--primary); padding:10px; border-radius:10px; border:1px solid var(--glass-border); margin-top:10px; display:none; flex-direction:column; gap:10px; min-width:120px;" class="dropdown-menu">
                    <a href="logout.php" style="margin:0; color:#ff6b6b; text-decoration:none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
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
            <a href="login.php" style="color:var(--accent); text-decoration:none; font-weight:600;"><i class="fa-solid fa-user"></i> Login / Sign Up</a>
        <?php endif; ?>
    </div>
</header>

<div class="container" id="cartContainer"></div>

<div class="empty-cart" id="emptyCartMsg">
    <h2>Your cart is empty</h2>
    <p>Add some delicious food!</p>
</div>

<div class="checkout-bar" id="checkoutBar">
    <div>
        <strong>Total: ₹<span id="totalDisplay">0</span></strong>
    </div>
    <button class="checkout-btn" onclick="proceedCheckout()">Checkout</button>
</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];
const container = document.getElementById("cartContainer");
const emptyMsg = document.getElementById("emptyCartMsg");
const checkoutBar = document.getElementById("checkoutBar");
const totalDisplay = document.getElementById("totalDisplay");

function renderCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
    container.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        emptyMsg.style.display = "block";
        checkoutBar.style.display = "none";
        return;
    }

    emptyMsg.style.display = "none";
    checkoutBar.style.display = "flex";

    cart.forEach((item, index) => {
        let price = parseFloat(item.price) || 0;
        let qty = parseInt(item.qty) || 1;
        total += price * qty;

        const div = document.createElement("div");
        div.className = "cart-item";

        div.innerHTML = `
            <img src="${item.image}" 
                 onerror="this.src='images/placeholder.jpg'">
            <div class="item-info">
                <h3>${item.name}</h3>
                <p class="price">₹${price}</p>
            </div>

            <div class="qty-wrapper">
                <button class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                <span>${qty}</span>
                <button class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
            </div>

            <button class="remove-btn" onclick="removeItem(${index})">
                <i class="fa-solid fa-trash"></i>
            </button>
        `;
        container.appendChild(div);
    });

    totalDisplay.innerText = total;
}

function updateQty(index, change) {
    if (cart[index].qty + change > 0) {
        cart[index].qty += change;
    } else {
        if (confirm("Remove this item?")) {
            cart.splice(index, 1);
        }
    }
    renderCart();
}

function removeItem(index) {
    if (confirm("Are you sure?")) {
        cart.splice(index, 1);
        renderCart();
    }
}

function proceedCheckout() {
    // ── SERVICEABILITY GATE ──
    if (typeof enforceServiceable === 'function' && !enforceServiceable()) {
        return; // location_manager.js shows the modal
    }
    window.location.href = "checkout.php";
}

renderCart();
</script>

<!-- Location Manager Script -->
<script src="location_manager.js"></script>

</body>
</html>
