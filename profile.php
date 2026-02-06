<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$currentPage = 'profile';
$message = '';
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch user's created quests
$createdQuests = [];
$stmt = $conn->prepare("SELECT * FROM quests WHERE creator_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while($row = $result->fetch_assoc()) {
    $createdQuests[] = $row;
}

// Fetch user's attempted quests
$attemptedQuests = [];
$stmt2 = $conn->prepare("SELECT qa.*, q.title FROM quest_attempts qa JOIN quests q ON qa.quest_id=q.quest_id WHERE qa.user_id=? ORDER BY qa.attempted_at DESC");
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$result2 = $stmt2->get_result();
while($row = $result2->fetch_assoc()) {
    $attemptedQuests[] = $row;
}

// Handle profile update
if(isset($_POST['update_profile'])){
    $newUsername = trim($_POST['username']);
    $newEmail = trim($_POST['email']);
    $newPass = trim($_POST['password']);

    if($newUsername && $newEmail){
        if($newPass){
            $hashed = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE user_id=?");
            $stmt->bind_param("sssi", $newUsername, $newEmail, $hashed, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE user_id=?");
            $stmt->bind_param("ssi", $newUsername, $newEmail, $user_id);
        }
        if($stmt->execute()){
            $message = "Profile updated successfully!";
            $_SESSION['username'] = $newUsername; // update session
        } else {
            $message = "Update failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - Quest Manager</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/profile.css">
    <script src="assets/js/profile.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg'><text y='32' font-size='32'>👤</text></svg>">
</head>
<body>
<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
        <?php include 'topbar.php'; ?>

        <main class="main-content">
            <div class="profile-page-header">
                <h1><i class="fas fa-user-circle"></i> Profile</h1>
                <?php if($message): ?>
                    <div class="profile-alert success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo htmlspecialchars($message); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="profile-form-container">
                <form method="POST" class="profile-simple-form">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Username:
                        </label>
                        <input type="text" name="username" class="form-input" 
                               value="<?php echo htmlspecialchars($username); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Email:
                        </label>
                        <input type="email" name="email" class="form-input" 
                               value="<?php
                                    $stmt = $conn->prepare("SELECT email FROM users WHERE user_id=?");
                                    $stmt->bind_param("i", $user_id);
                                    $stmt->execute();
                                    $res = $stmt->get_result()->fetch_assoc();
                                    echo htmlspecialchars($res['email']);
                                ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i>
                            New Password (leave blank to keep current)
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" name="password" class="form-input" 
                                   placeholder="Enter new password">
                            <button type="button" class="password-toggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength-meter">
                            <div class="strength-bar"></div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="update_profile" class="btn-primary">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>