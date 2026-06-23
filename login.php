<?php
session_start();

// EDIT YOUR PASSWORD HERE
$correctPassword = "MySecretPassword123"; 

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enteredPassword = $_POST['password'] ?? '';

    if ($enteredPassword === $correctPassword) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = "Invalid admin password. Try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">

    <div class="login-card">
        <h2>Admin Gateway</h2>
        <p>Please enter your management password to gain posting privileges.</p>
        
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="password" name="password" placeholder="Enter Admin Password" required>
            <button type="submit" class="w-100">Unlock Panel</button>
        </form>
        <a href="index.php" class="back-link">← Back to Homepage</a>
    </div>

</body>
</html>