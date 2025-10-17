<?php 
include 'db.php';
$notify = '';

$fullname = '';
$email = '';
$password = '';
$confirm_password = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Validate fields
    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        $notify = "<div class='notification error'>⚠️ Please fill in all fields.</div>";
    } 
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $notify = "<div class='notification error'>❌ Invalid email format.</div>";
    } 
    else if ($password !== $confirm_password) {
        $notify = "<div class='notification error'>❌ Passwords do not match.</div>";
    } 
    else {
        // ✅ Check if email already exists
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($check && $check->num_rows > 0) {
            $notify = "<div class='notification error'>❌ Email already registered.</div>";
        } else {
            // ✅ Insert into database
            $sql = "INSERT INTO users (fullname, email, password) 
                    VALUES ('$fullname', '$email', '$hashed_password')";
            if ($conn->query($sql)) {
                $notify = "<div class='notification success'>✅ Successfully Registered!</div>";
                $fullname = '';
                $email = '';
                $password = '';
                $confirm_password = '';
            } else {
                $notify = "<div class='notification error'>❌ Error: " . $conn->error . "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account</title>
<link rel="stylesheet" href="account_style/style.css">
<style>
.notification {
    position: absolute;
    top: 40px;
    right: 50%;
    transform: translateX(50%);
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: 500;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    opacity: 1;
    transition: opacity 0.5s ease;
    z-index: 1000;
}
.success { background: #28a745; color: #fff; }
.error { background: #dc3545; color: #fff; }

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

<?= $notify ?>

<div class="login-container">
    <form action="" method="POST" class="login-form">
        <h2>Create Account</h2>
        <p>Register a new account</p>

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="fullname" placeholder="Enter your full name" 
                   value="<?= htmlspecialchars($fullname) ?>" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" 
                   value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" placeholder="Enter your password" 
                       value="<?= htmlspecialchars($password) ?>" required>
                <img src="loginImage/closing.png" id="togglePassword" class="toggle-eye" alt="toggle">
            </div>
        </div>

        <div class="input-group">
            <label>Confirm Password</label>
            <div class="password-wrapper">
                <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm your password" 
                       value="<?= htmlspecialchars($confirm_password) ?>" required>
                <img src="loginImage/closing.png" id="toggleConfirmPassword" class="toggle-eye" alt="toggle">
            </div>
        </div>

        <button type="submit" class="btn">Register</button>

        <div class="footer-text">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </form>
</div>

<script>
// Toggle password visibility
function setupToggle(inputId, toggleId) {
    const input = document.getElementById(inputId);
    const toggle = document.getElementById(toggleId);

    toggle.addEventListener('click', () => {
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        toggle.src = isPassword ? 'loginImage/opening.png' : 'loginImage/closing.png';
    });
}

setupToggle('password', 'togglePassword');
setupToggle('confirmPassword', 'toggleConfirmPassword');
</script>

</body>
</html>
