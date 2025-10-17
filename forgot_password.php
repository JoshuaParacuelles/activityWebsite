<?php
include 'db.php';
$notify = '';
$email = '';
$fullname = '';
$step = 1;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Step 1: Check email
    if (isset($_POST['check_email'])) {
        $email = trim($_POST['email']);
        $query = $conn->query("SELECT fullname FROM users WHERE email = '$email'");

        if ($query && $query->num_rows > 0) {
            $user = $query->fetch_assoc();
            $fullname = $user['fullname'];
            $step = 2; 
        } else {
            $notify = "<div class='notify error'>⚠️ Email not found.</div>";
        }
    }

    // Step 2: Change password
    if (isset($_POST['change_pass'])) {
        $email = trim($_POST['email']);
        $new_password = trim($_POST['new_password']);
        $confirm_password = trim($_POST['confirm_password']);

        if (empty($new_password) || empty($confirm_password)) {
            $notify = "<div class='notify error'>⚠️ Please fill in all fields.</div>";
            $step = 2;
        } elseif ($new_password !== $confirm_password) {
            $notify = "<div class='notify error'>❌ Passwords do not match.</div>";
            $step = 2;
        } else {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $conn->query("UPDATE users SET password='$hashed' WHERE email='$email'");
            if ($update) {
                $notify = "<div class='notify success'>✅ Password successfully changed!</div>";
                $step = 2;
            } else {
                $notify = "<div class='notify error'>❌ Error updating password: " . $conn->error . "</div>";
                $step = 2;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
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
        .notify.success { background: #28a745; color: #fff; }
        .notify.error { background: #dc3545; color: #fff; }

        @keyframes fadeOut {
            0% { opacity: 1; top: 20px; }
            80% { opacity: 1; top: 20px; }
            100% { opacity: 0; top: 0; }
        }
    </style>
</head>
<body>

<?= $notify ?>

<div class="login-container">
    <form action="" method="POST" class="login-form">
        <?php if ($step == 1): ?>
            <h2>Forgot Password</h2>
            <p>Enter your email to verify your account</p>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email"
                       value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <button type="submit" name="check_email" class="btn">Verify Email</button>

            <div class="footer-text">
                <a href="login.php">Back to Login</a>
            </div>

        <?php elseif ($step == 2): ?>
            <h2>Hello, <?= htmlspecialchars($fullname) ?>!</h2>
            <p>You can now change your password</p>

            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

            <div class="input-group">
                <label>New Password</label>
                <input type="password" name="new_password" placeholder="Enter new password" required>
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm new password" required>
            </div>

            <button type="submit" name="change_pass" class="btn">Change Password</button>

            <div class="footer-text">
                <a href="login.php">Back to Login</a>
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
    setTimeout(() => {
        const notif = document.querySelector('.notify');
        if (notif) notif.style.opacity = '0';
    }, 3000);
</script>

</body>
</html>
