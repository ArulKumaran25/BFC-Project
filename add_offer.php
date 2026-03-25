<?php
require_once '../db.php';  // Your existing db.php

if ($_POST && isset($_POST['add_offer'])) {
    try {
        $title = $_POST['title'];
        $original_price = $_POST['original_price'];
        $offer_price = $_POST['offer_price'];
        $discount = $_POST['discount'];
        
        $target_dir = "uploads/offers/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $image = $_FILES['image']['name'];
        $imageFileType = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        $newImageName = 'offer_' . time() . '.' . $imageFileType;
        $target_file = $target_dir . $newImageName;
        
        // Validate image
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check === false) {
            throw new Exception("File is not an image.");
        }
        
        if ($_FILES['image']['size'] > 5000000) { // 5MB
            throw new Exception("Image too large.");
        }
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            if (isset($pdo)) {
                $stmt = $pdo->prepare("INSERT INTO offers (title, original_price, offer_price, discount, image, status) VALUES (?, ?, ?, ?, ?, 'active')");
                $stmt->execute([$title, $original_price, $offer_price, $discount, $newImageName]);
            } elseif (isset($conn)) {
                $stmt = $conn->prepare("INSERT INTO offers (title, original_price, offer_price, discount, image, status) VALUES (?, ?, ?, ?, ?, 'active')");
                $stmt->execute([$title, $original_price, $offer_price, $discount, $newImageName]);
            }
            $success = "Offer added successfully! 🎉";
        }
    } catch(Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Offer - BFC Hotel Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2a44, #123c63);
            color: white;
            padding: 50px;
            min-height: 100vh;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(212,175,55,0.2);
        }
        h1 {
            color: #d4af37;
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 30px;
            font-family: 'Playfair Display', serif;
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #d4af37;
            font-weight: 600;
        }
        input[type="text"], input[type="number"], input[type="file"] {
            width: 100%;
            padding: 15px;
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 12px;
            background: rgba(255,255,255,0.1);
            color: white;
            font-size: 1rem;
            transition: 0.3s;
        }
        input[type="text"]:focus, input[type="number"]:focus {
            outline: none;
            border-color: #d4af37;
            background: rgba(255,255,255,0.2);
        }
        input::placeholder { color: rgba(255,255,255,0.7); }
        .btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(45deg, #d4af37, #f1c94b);
            color: #0f2a44;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 800;
            cursor: pointer;
            transition: 0.4s;
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(212,175,55,0.4);
        }
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .alert-success { background: rgba(74,222,128,0.3); border: 1px solid #4ade80; }
        .alert-error { background: rgba(239,68,68,0.3); border: 1px solid #ef4444; }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #d4af37;
            text-decoration: none;
            padding: 10px 20px;
            border: 2px solid #d4af37;
            border-radius: 25px;
            transition: 0.3s;
        }
        .back-btn:hover {
            background: #d4af37;
            color: #0f2a44;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../index.html" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Site</a>
        <h1><i class="fas fa-percentage"></i> Add New Offer</h1>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Offer Title</label>
                <input type="text" name="title" placeholder="e.g., Chicken Biryani Mega Deal" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-rupee-sign"></i> Original Price (₹)</label>
                <input type="number" name="original_price" step="0.01" placeholder="320" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-rupee-sign"></i> Offer Price (₹)</label>
                <input type="number" name="offer_price" step="0.01" placeholder="250" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-percent"></i> Discount (%)</label>
                <input type="number" name="discount" placeholder="20" max="90" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-image"></i> Offer Image</label>
                <input type="file" name="image" accept="image/*" required>
            </div>
            
            <button type="submit" name="add_offer" class="btn">
                <i class="fas fa-plus"></i> Add Offer Now
            </button>
        </form>
    </div>
</body>
</html>