<?php
session_start();
require 'db.php'; // Use existing DB connection

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Correct password, setup session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                header("Location: menu.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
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
    <title>Login | BFC Hotel</title>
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
            max-width: 450px;
            margin: 60px auto;
            width: 90%;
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
        
        .alert-success {
            background: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #2ecc71;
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
            <h2>Welcome Back</h2>
            
            <?php if (isset($_GET['registered'])) : ?>
                <div class="alert-success">Registration successful! Please login.</div>
            <?php endif; ?>

            <?php if (!empty($error)) : ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" novalidate>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars($email ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password_input" name="password" placeholder="Enter your password" value="<?= htmlspecialchars($password ?? '') ?>">
                        <i class="fa-solid fa-eye" onclick="togglePassword('password_input', this)"></i>
                    </div>
                </div>
                
                <button type="submit" class="primary-btn">Login <i class="fa-solid fa-right-to-bracket" style="margin-left: 8px;"></i></button>
            </form>

            <a href="signup.php" class="switch-link">Don't have an account? <span>Sign Up</span></a>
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
