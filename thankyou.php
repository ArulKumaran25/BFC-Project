<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmed | BFC Hotel</title>

<!-- FONTS -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

<!-- ICONS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
:root {
    --primary:#0f2a44; --secondary:#123c63; --accent:#d4af37; --accent-light:#f1c94b;
    --text-light:#f8fafc; --glass:rgba(255,255,255,0.08); --glass-strong:rgba(255,255,255,0.12);
    --glass-border:rgba(255,255,255,0.1); --shadow:0 8px 32px 0 rgba(0,0,0,0.3); --success:#00b894;
}
* {margin:0;padding:0;box-sizing:border-box;}
body {font-family:'Poppins',sans-serif;background:radial-gradient(circle at top left,var(--secondary),var(--primary)); color:var(--text-light); min-height:100vh; display:flex; flex-direction:column; align-items:center;}
header {width:100%; padding:20px 40px; background:rgba(15,42,68,0.85); backdrop-filter:blur(15px); display:flex; justify-content:space-between; border-bottom:1px solid var(--glass-border);}
.logo {font-family:'Playfair Display',serif; font-size:1.5rem; color:var(--accent); text-decoration:none; font-weight:800;}
.menu-btn {background:rgba(255,255,255,0.1); color:#fff; padding:10px 20px; border-radius:30px; text-decoration:none; border:1px solid var(--glass-border);}
.menu-btn:hover {background:var(--accent); color:var(--primary);}
.main-container {max-width:500px; width:100%; margin:50px auto; text-align:center;}
.success-card {background:var(--glass); backdrop-filter:blur(15px); border:1px solid var(--glass-border); border-radius:25px; padding:40px; box-shadow:var(--shadow);}
.success-icon {font-size:5rem; color:var(--success); margin-bottom:20px; animation:bounce 2s infinite;}
@keyframes bounce {0%,20%,50%,80%,100%{transform:translateY(0);} 40%{transform:translateY(-10px);} 60%{transform:translateY(-5px);}}
h1 {font-family:'Playfair Display',serif;color:var(--accent); font-size:2.2rem; margin-bottom:10px;}
.subtitle {font-size:1rem; opacity:0.8; margin-bottom:30px;}
.order-info {display:grid; grid-template-columns:repeat(2,1fr); gap:15px; background:rgba(0,0,0,0.2); padding:20px; border-radius:15px; margin-bottom:25px;}
.info-item label {display:block; font-size:0.85rem; opacity:0.6; margin-bottom:5px;}
.info-item p {font-size:1.1rem; font-weight:600; color:#fff;}
.amount {color:var(--accent) !important; font-size:1.2rem !important;}
.btn-group {display:flex; justify-content:center; gap:15px; margin-top:20px;}
.btn {padding:12px 25px; border-radius:50px; border:none; font-weight:700; font-size:1rem; cursor:pointer; display:flex; align-items:center; gap:10px;}
.btn-track {background:linear-gradient(45deg,var(--accent),var(--accent-light)); color:var(--primary);}
.btn-track:hover {transform:translateY(-3px);}
.btn-more {background:transparent; border:2px solid var(--accent); color:var(--accent);}
.btn-more:hover {background:var(--accent); color:var(--primary);}
.tracking-section {background:var(--glass); border-radius:20px; padding:20px; margin-top:25px; border:1px solid var(--glass-border); display:none; text-align:left;}
.status {font-weight:600; margin-bottom:10px;}
.timeline {position:relative; margin-top:10px;}
.timeline-item {margin-bottom:15px;}
.timeline-icon {display:inline-block; width:20px; height:20px; border-radius:50%; background:var(--accent); margin-right:10px;}
.timeline-content {display:inline-block;}
</style>
</head>

<body>
<header>
    <a href="index.html" class="logo">🍴 BFC Hotel</a>
    <a href="menu.php" class="menu-btn"><i class="fa-solid fa-utensils"></i> Menu</a>
</header>

<div class="main-container">
    <div class="success-card">
        <div class="success-icon"><i class="fa-regular fa-circle-check"></i></div>
        <h1>Order Confirmed!</h1>
        <p class="subtitle">Your delicious food is on its way. 🍛</p>

        <div class="order-info">
            <div class="info-item">
                <label>Order ID</label>
                <p id="orderIdDisplay">Loading...</p>
            </div>
            <div class="info-item">
                <label>Total Amount</label>
                <p id="orderTotalDisplay" class="amount">₹0</p>
            </div>
            <div class="info-item" style="grid-column:1/-1;">
                <label>Payment Method</label>
                <p id="paymentMethodDisplay">Loading...</p>
            </div>
        </div>

        <div class="btn-group">
            <button class="btn btn-track" onclick="toggleTracking()"> <i class="fa-solid fa-location-dot"></i> Track Order </button>
            <button class="btn btn-more" onclick="orderMore()"> <i class="fa-solid fa-plus"></i> Order More </button>
        </div>

        <div class="tracking-section" id="trackingSection">
            <div class="status">Order Tracking</div>
            <div id="trackingTimeline">Loading...</div>
        </div>
    </div>
</div>

<script>
let currentOrderId = localStorage.getItem('orderId') || 'ORD' + Date.now();
let orderTotal = parseFloat(localStorage.getItem('orderTotal')) || 0;
let paymentMethod = localStorage.getItem('paymentMethod') || 'COD';
let trackingInterval;

document.getElementById('orderIdDisplay').textContent = currentOrderId;
document.getElementById('orderTotalDisplay').textContent = '₹' + orderTotal.toLocaleString('en-IN');
document.getElementById('paymentMethodDisplay').textContent = paymentMethod;

function orderMore(){
    if(confirm('Start a new order? Cart will be cleared.')){
        localStorage.removeItem('cart');
        window.location.href='menu.php';
    }
}

function toggleTracking(){
    const section = document.getElementById('trackingSection');
    if(section.style.display === 'block'){
        section.style.display = 'none';
        clearInterval(trackingInterval);
    } else {
        section.style.display = 'block';
        fetchTracking(); // fetch immediately
        trackingInterval = setInterval(fetchTracking, 5000); // update every 5s
    }
}

function fetchTracking(){
    fetch('track_order.php?order_id=' + currentOrderId)
    .then(res => res.json())
    .then(data => {
        const timeline = document.getElementById('trackingTimeline');
        if(data.success){
            const status = data.order.status;
            const steps = ['received','preparing','ready','out-for-delivery','delivered'];
            let html = '';
            steps.forEach(s => {
                html += `<div class="timeline-item">
                            <span class="timeline-icon" style="background:${s===status?'#00b894':'#555'}"></span>
                            <span class="timeline-content">${s.replace(/-/g,' ').toUpperCase()}</span>
                         </div>`;
            });
            timeline.innerHTML = html;
        } else {
            document.getElementById('trackingTimeline').textContent = data.message;
        }
    })
    .catch(err=>{
        document.getElementById('trackingTimeline').textContent = 'Error fetching status';
    });
}
</script>
</body>
</html>
