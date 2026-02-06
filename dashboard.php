<?php
session_start();
require 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
$currentPage = 'dashboard';
// Fetch some user info (optional)
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Example: Fetch latest quests
$quests = [];
$stmt = $conn->prepare("SELECT * FROM quests ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$result = $stmt->get_result();
while($row = $result->fetch_assoc()){
    $quests[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Questify</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <script src="assets/js/dashboard.js" defer></script>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg'><text y='32' font-size='32'>⭐</text></svg>">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        
        <div class="content-wrapper">
            <?php include 'topbar.php'; ?>
          <!-- Main content -->
         <main class="main-content">
            <header>
                <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
                <p>Here are the latest quests you can try:</p>
            </header>

            <section class="quest-list">
                <?php if(empty($quests)): ?>
                    <p>No quests found. <a href="create_quest.php">Create one now!</a></p>
                <?php else: ?>
                    <div class="quests-grid">
                        <?php foreach($quests as $q): ?>
                            <div class="quest-card">
                                <h3><?php echo htmlspecialchars($q['title']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($q['description'],0,100)) . '...'; ?></p>
                                <?php if($q['creator_id'] != $user_id): ?>
                                    <a href="quest_details.php?id=<?php echo $q['quest_id']; ?>">View & Attempt</a>
                                    <?php else: ?>
                                        <span class="creator-badge">My Quest</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
         </main>
        </div>
    </div>
</body>
</html>
