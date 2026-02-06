<?php
session_start();
require 'config.php';

$message = '';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Quest Manager</title>
    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="assets/js/login.js" defer></script>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-chess-knight logo-icon"></i>
            <span class="logo-text">Questify</span>
        </div>
        
        <h2>Welcome Back</h2>
        <p class="subtitle">Login to continue managing your quests</p>

        <!-- PHP error message area -->
        <?php if(isset($message) && $message): ?>
            <p class="error-msg"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST" class="login-form" action="" id="loginForm">
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" id="username" placeholder="Enter username or email" required>
            </div>
            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Enter password" required>
                <a href="#" class="forgot-password">Forgot password?</a>
            </div>

            <button type="submit" name="login" class="btn-submit">Login</button>

            <div class="divider">
                <span>Don't have an account?</span>
            </div>

            <div class="login-links">
                <a href="signup.php" class="login-link">Create a new account</a>
            </div>
        </form>
    </div>
</body>
</html>
