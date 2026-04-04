<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | BFC Hotel</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600;800&display=swap"
        rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #0f2a44;
            --secondary: #123c63;
            --accent: #d4af37;
            --accent-light: #f1c94b;
            --text-light: #f8fafc;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.1);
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
        }

        header {
            padding: 20px 40px;
            background: rgba(15, 42, 68, 0.9);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--accent);
            text-decoration: none;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 900;
        }

        .back-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .back-link:hover {
            color: var(--accent);
        }

        .checkout-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 40px;
        }

        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
        }

        h2 {
            color: var(--accent);
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-family: 'Playfair Display', serif;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            opacity: 0.9;
        }

        input,
        textarea {
            width: 100%;
            padding: 15px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: #fff;
            margin-bottom: 20px;
            font-size: 1rem;
        }

        input:focus,
        textarea:focus {
            border-color: var(--accent);
            outline: none;
            background: rgba(0, 0, 0, 0.4);
        }

        textarea {
            resize: none;
            height: 100px;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .payment-option {
            padding: 20px;
            border: 2px solid var(--glass-border);
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .payment-option:hover {
            border-color: var(--accent);
            background: rgba(212, 175, 55, 0.05);
        }

        .payment-option.active {
            border-color: var(--accent);
            background: rgba(212, 175, 55, 0.1);
        }

        .payment-option i {
            font-size: 1.8rem;
            display: block;
            margin-bottom: 10px;
            opacity: 0.7;
        }

        .payment-option.active i {
            opacity: 1;
            color: var(--accent);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--glass-border);
            font-size: 1.4rem;
            color: var(--accent);
            font-weight: 700;
        }

        .primary-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(45deg, var(--accent), var(--accent-light));
            color: var(--primary);
            border: none;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .primary-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
        }

        .primary-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .error-msg {
            color: #ff6b6b;
            background: rgba(255, 107, 107, 0.1);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #ff6b6b;
            display: none;
        }

        #processing {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 42, 68, 0.95);
            backdrop-filter: blur(10px);
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            z-index: 1000;
            color: white;
            text-align: center;
        }

        .spinner {
            font-size: 4rem;
            color: var(--accent);
            margin-bottom: 20px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @media(max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
                gap: 20px;
                margin: 20px auto;
            }

            header {
                padding: 15px 20px;
            }
        }
    </style>
</head>

<body>

    <header>
        <a href="index.html" class="logo">
            <i class="fa-solid fa-hotel" style="font-size: 2rem;"></i> BFC Hotel
        </a>
        <div style="display:flex; align-items:center; gap:20px;">
            <a href="cart.php" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Back to Cart
            </a>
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

    <div class="checkout-container">

        <!-- LEFT FORM -->
        <div class="glass-card">
            <h2><i class="fa-solid fa-address-card"></i> Shipping Details</h2>

            <div id="errorMsg" class="error-msg"></div>

            <form id="checkoutForm">
                <label>Full Name <span style="color: var(--accent);">*</span></label>
                <input type="text" id="name" placeholder="John Doe" required>

                <label>Phone Number <span style="color: var(--accent);">*</span></label>
                <input type="tel" id="phone" placeholder="+91 98765 43210" required>

                <label>Delivery Address <span style="color: var(--accent);">*</span></label>
                <textarea id="address" placeholder="House No, Street, City, PIN Code..." required></textarea>
            </form>

            <h2 style="margin-top:30px;"><i class="fa-solid fa-wallet"></i> Payment Method</h2>

            <div class="payment-grid">
                <div class="payment-option active" onclick="selectPayment('COD', this)">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    <div>Cash on Delivery</div>
                </div>
                <div class="payment-option" onclick="selectPayment('UPI', this)">
                    <i class="fa-solid fa-qrcode"></i>
                    <div>UPI / QR Code</div>
                </div>
            </div>

            <button type="submit" form="checkoutForm" class="primary-btn" id="submitBtn">
                Confirm Order <i class="fa-solid fa-check-circle"></i>
            </button>
        </div>

        <!-- RIGHT SUMMARY -->
        <div class="glass-card">
            <h2><i class="fa-solid fa-bag-shopping"></i> Order Summary</h2>

            <div id="items">
                <div style="text-align:center; opacity:0.5; padding:20px;">
                    <i class="fa-solid fa-cart-shopping" style="font-size:2rem"></i><br>
                    Loading cart...
                </div>
            </div>

            <div class="total-row">
                <span>Total Amount</span>
                <span>₹<span id="total">0</span></span>
            </div>
        </div>

    </div>

    <!-- PROCESSING SCREEN -->
    <div id="processing">
        <i class="fa-solid fa-circle-notch spinner"></i>
        <h2>Processing your order...</h2>
        <p style="opacity:0.8;">Saving to database</p>
    </div>

    <script>
        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        let selectedPayment = "COD";
        let orderTotal = 0;

        // ── SERVICEABILITY GUARD (runs before anything else) ──
        (function() {
            const loc    = localStorage.getItem('delivery_location');
            const isServ = localStorage.getItem('is_serviceable');
            if (!loc || isServ !== 'true') {
                alert('Please select a valid serviceable delivery location before checking out.');
                window.location.href = 'menu.php';
            }
        })();

        // Load summary on page load
        window.addEventListener('load', () => {
            // Pre-fill city in the address placeholder
            const savedLoc = localStorage.getItem('delivery_location');
            if (savedLoc) {
                const addrField = document.getElementById('address');
                if (addrField && !addrField.value) {
                    addrField.placeholder = `House No, Street, ${savedLoc}...`;
                }
            }
            if (cart.length === 0) {
                document.getElementById('items').innerHTML = `
                    <div style="text-align:center; padding:40px; color:var(--accent);">
                        <i class="fa-solid fa-cart-shopping" style="font-size:3rem; margin-bottom:15px;"></i>
                        <p>Your cart is empty!</p>
                        <a href="menu.php" style="color:var(--accent-light); text-decoration:none;">👉 Go to Menu</a>
                    </div>`;
                return;
            }
            loadSummary();
        });

        function loadSummary() {
            let html = "";
            orderTotal = 0;

            cart.forEach(item => {
                let price = parseFloat(item.price) || 0;
                let qty = parseInt(item.qty) || 1;
                let itemTotal = price * qty;
                orderTotal += itemTotal;

                html += `
                    <div class="summary-item">
                        <span>${item.name} <strong style="color:var(--accent)">×${qty}</strong></span>
                        <strong>₹${itemTotal.toLocaleString('en-IN')}</strong>
                    </div>`;
            });

            document.getElementById("items").innerHTML = html;
            document.getElementById("total").textContent = orderTotal.toLocaleString('en-IN');
        }

        function selectPayment(method, element) {
            selectedPayment = method.toUpperCase();
            document.querySelectorAll(".payment-option").forEach(opt => opt.classList.remove("active"));
            element.classList.add("active");
        }

        function showError(msg) {
            const div = document.getElementById("errorMsg");
            div.textContent = msg;
            div.style.display = "block";
            div.scrollIntoView({ behavior: 'smooth', block: 'center' });

            setTimeout(() => div.style.display = "none", 6000);
        }

        // SUBMIT ORDER
        document.getElementById("checkoutForm").addEventListener("submit", async (e) => {
            e.preventDefault();

            const name = document.getElementById("name").value.trim();
            const phone = document.getElementById("phone").value.trim();
            const address = document.getElementById("address").value.trim();

            if (!name || !phone || !address) {
                showError("Please fill all required fields marked with *");
                return;
            }

            if (phone.length < 10) {
                showError("Please enter a valid phone number (10+ digits)");
                return;
            }

            if (cart.length === 0) {
                showError("Your cart is empty!");
                return;
            }

            const submitBtn = document.getElementById("submitBtn");
            const processing = document.getElementById("processing");

            submitBtn.disabled = true;
            submitBtn.innerHTML = "Saving Order... <i class='fa-solid fa-spinner fa-spin'></i>";
            processing.style.display = "flex";

            try {
                const orderId = "ORD" + Date.now();

                const orderData = {
                    order_id: orderId,
                    customer_name: name,
                    phone: phone,
                    address: address,
                    delivery_location: localStorage.getItem('delivery_location') || '',
                    total_amount: orderTotal,
                    payment_method: selectedPayment,
                    items: cart,
                    timestamp: new Date().toISOString()
                };

                console.log("Sending Order Data:", orderData);

                // Save to database
                const res = await fetch("save_order.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(orderData)
                });

                const responseText = await res.text();
                console.log("save_order.php raw response:", responseText);

                let result;
                try {
                    result = JSON.parse(responseText);
                } catch (err) {
                    showError("save_order.php returned invalid JSON. Check PHP error.");
                    throw new Error("Invalid JSON from PHP: " + responseText);
                }

                if (result.success) {
                    // Store for thankyou page
                    localStorage.setItem("orderId", orderId);
                    localStorage.setItem("orderTotal", orderTotal);
                    localStorage.setItem("paymentMethod", selectedPayment);

                    localStorage.removeItem("cart");

                    window.location.href = "thankyou.php";
                    return;
                } else {
                    showError(result.message || "Order saving failed!");
                }

            } catch (err) {
                console.error(err);
                showError("Failed to save order. Please try again.");
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = "Confirm Order <i class='fa-solid fa-check-circle'></i>";
                processing.style.display = "none";
            }
        });
    </script>

    <!-- Location Manager Script -->
    <script src="location_manager.js"></script>

</body>

</html>
