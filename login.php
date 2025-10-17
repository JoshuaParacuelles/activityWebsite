<?php
include 'db.php';
$message = '';

$email = '';
$password = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($email) || empty($password)) {
        $message = "<div class='notify error'>⚠️ Please fill in all fields.</div>";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='notify error'>❌ Invalid email format.</div>";
    } else {
        // ✅ Search by email
        $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['email'] = $user['email'];
                $_SESSION['fullname'] = $user['fullname'];
                header("Location: index.php");
                exit;
            } else {
                $message = "<div class='notify error'>❌ Incorrect password.</div>";
            }
        } else {
            $message = "<div class='notify error'>⚠️ Account does not exist.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Form</title>
<link rel="stylesheet" href="account_style/style.css">

<style>
.notify {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    padding: 14px 30px;
    border-radius: 8px;
    font-weight: 500;
    text-align: center;
    animation: fadeOut 3s ease forwards;
    z-index: 9999;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}
.notify.success { background: #28a745; color: white; }
.notify.error { background: #dc3545; color: white; }

@keyframes fadeOut {
    0% { opacity: 1; top: 20px; }
    80% { opacity: 1; top: 20px; }
    100% { opacity: 0; top: 0; }
}

.password-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}
.password-wrapper input {
    width: 100%;
    padding-right: 35px;
    box-sizing: border-box;
}
.toggle-eye {
    position: absolute;
    right: 10px;
    width: 18px;
    height: 18px;
    opacity: 0.5;
    cursor: pointer;
    transition: 0.2s ease;
}
.toggle-eye:hover {
    opacity: 0.9;
    transform: scale(1.1);
}
</style>
</head>
<body>

<?= $message ?>

<div class="login-container">
    <form action="" method="POST" class="login-form" id="loginForm">
        <h2>Welcome Back</h2>
        <p>Login to your account</p>

        <div class="input-group">
            <label>Email</label>
            <input 
                type="email" 
                name="email" 
                placeholder="Enter your email" 
                value="<?= htmlspecialchars($email) ?>" 
                required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <div class="password-wrapper">
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="Enter your password" 
                    value="<?= htmlspecialchars($password) ?>" 
                    required>
                <img src="loginImage/closing.png" id="togglePassword" class="toggle-eye" alt="toggle">
            </div>
        </div>

        <button type="submit" class="btn" id="loginBtn">Login</button>

        <div class="footer-text">
            <a href="forgot_password.php">Forgot Password?</a>
            <span> | </span>
            <a href="register.php">Create an Account</a>
        </div>
    </form>
</div>

<script>
const passwordField = document.getElementById('password');
const toggleIcon = document.getElementById('togglePassword');
const loginForm = document.getElementById('loginForm');

// Always start hidden
window.addEventListener('load', () => {
    passwordField.type = 'password';
    toggleIcon.src = 'loginImage/closing.png';
});

// Toggle visibility
toggleIcon.addEventListener('click', () => {
    const isPassword = passwordField.type === 'password';
    passwordField.type = isPassword ? 'text' : 'password';
    toggleIcon.src = isPassword ? 'loginImage/opening.png' : 'loginImage/closing.png';
});

// Reset eye before form submits
loginForm.addEventListener('submit', () => {
    passwordField.type = 'password';
    toggleIcon.src = 'loginImage/closing.png';
});
</script>

</body>
</html>
