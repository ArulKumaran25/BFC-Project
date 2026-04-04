<?php
session_start();
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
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
        $error = "Password must be at least 8 characters long, contain at least 1 uppercase letter, 1 number, and 1 special character.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = "Email address is already registered.";
        } else {
            // Hash password and insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $insert = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $full_name, $email, $phone, $hashed_password);
            
            if ($insert->execute()) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Registration failed. Please try again later.";
            }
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
    <title>Sign Up | BFC Hotel</title>
    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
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

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top left, var(--secondary), var(--primary));
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .back-link:hover { color: var(--accent); }

        .auth-container {
            max-width: 500px;
            margin: 40px auto;
            width: 90%;
            padding-bottom: 40px;
        }

        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        h2 {
            color: var(--accent);
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-family: 'Playfair Display', serif;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        input {
            width: 100%;
            padding: 15px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: #fff;
            font-size: 1rem;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--accent);
            outline: none;
            background: rgba(0, 0, 0, 0.4);
        }
        
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            padding-right: 45px;
        }

        .password-wrapper i {
            position: absolute;
            right: 15px;
            cursor: pointer;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            transition: 0.3s;
        }

        .password-wrapper i:hover {
            color: var(--accent);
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
            margin-top: 10px;
            transition: 0.3s;
        }

        .primary-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
        }

        .alert-error {
            background: rgba(255, 107, 107, 0.1);
            color: #ff6b6b;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #ff6b6b;
            text-align: left;
            font-size: 0.9rem;
        }

        .switch-link {
            display: block;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.95rem;
        }

        .switch-link span { color: var(--accent); font-weight: 600; }
        .switch-link:hover span { text-decoration: underline; }
    </style>
</head>
<body>
    <header>
        <a href="index.html" class="logo">
            <i class="fa-solid fa-hotel" style="font-size: 1.5rem;"></i> BFC Hotel
        </a>
        <a href="menu.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Menu
        </a>
    </header>

    <div class="auth-container">
        <div class="glass-card">
            <h2>Create an Account</h2>
            
            <?php if (!empty($error)) : ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="signup.php" novalidate>
                <div class="form-group">
                    <label>Full Name <span style="color:var(--accent)">*</span></label>
                    <input type="text" name="full_name" placeholder="John Doe" value="<?= htmlspecialchars($full_name ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Email Address <span style="color:var(--accent)">*</span></label>
                    <input type="email" name="email" placeholder="john@example.com" value="<?= htmlspecialchars($email ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Phone Number (Optional)</label>
                    <input type="tel" name="phone" placeholder="+91 98765 43210" value="<?= htmlspecialchars($phone ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Password <span style="color:var(--accent)">*</span></label>
                    <div class="password-wrapper">
                        <input type="password" id="password_input" name="password" placeholder="Min 8 chars, 1 uppercase, 1 num, 1 special" value="<?= htmlspecialchars($password ?? '') ?>">
                        <i class="fa-solid fa-eye" onclick="togglePassword('password_input', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirm Password <span style="color:var(--accent)">*</span></label>
                    <div class="password-wrapper">
                        <input type="password" id="confirm_password_input" name="confirm_password" placeholder="Retype password" value="<?= htmlspecialchars($confirm_password ?? '') ?>">
                        <i class="fa-solid fa-eye" onclick="togglePassword('confirm_password_input', this)"></i>
                    </div>
                </div>
                
                <button type="submit" class="primary-btn">Sign Up <i class="fa-solid fa-user-plus" style="margin-left: 8px;"></i></button>
            </form>

            <a href="login.php" class="switch-link">Already have an account? <span>Login</span></a>
        </div>
    </div>
    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
