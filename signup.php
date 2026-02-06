<?php
session_start();
require 'config.php';

$message = '';

// Handle signup form submission
if(isset($_POST['signup'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);

    // Basic validation
    if($password !== $confirm){
        $message = "Passwords do not match!";
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $message = "Username or Email already exists!";
        } else {
            // Hash the password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $username, $email, $hashed);

            if($insert->execute()){
                // Save user session
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['username'] = $username;

                // Redirect to dashboard (relative path)
                header("Location: login.php");
                exit;
            } else {
                $message = "Signup failed! Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Quest Manager</title>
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
        
        <h2>Create an Account</h2>
        <p class="subtitle">Sign up to start managing your quests and adventures</p>

        <!-- PHP error message area -->
        <?php if(isset($message) && $message): ?>
            <p class="error-msg"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST" action="" class="login-form" id="signupForm">
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" id="username" placeholder="Enter username" required>
            </div>
            
            <div class="form-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder="Enter email" required>
            </div>
            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Enter password" required>
                <div class="password-strength">
                    <div class="password-strength-bar" id="passwordStrengthBar"></div>
                </div>
            </div>
            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password" required>
            </div>

            <p class="terms">
                By signing up or logging in, you consent to Quest Manager's 
                <a href="#" class="terms-link">Terms of Use</a> and <a href="#" class="terms-link">Privacy Policy</a>.
            </p>

            <button type="submit" name="signup" class="btn-submit">Sign Up</button>

            <div class="divider">
                <span>Already have an account?</span>
            </div>

            <div class="login-links">
                <a href="login.php" class="login-link">Log in to your account</a>
            </div>
        </form>
    </div>
</body>
</html>
