<?php
session_start();
require 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
$currentPage = 'quests';
// Fetch all quests
$quests = [];
$stmt = $conn->prepare("SELECT q.*, u.username 
                        FROM quests q 
                        JOIN users u ON q.creator_id = u.user_id 
                        ORDER BY q.created_at DESC");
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
    <title>All Quests - Quest Manager</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/quests.css">
    <script src="assets/js/quests.js" defer></script>
</head>
<body>
<div class="dashboard-container">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main content -->
    <main class="main-content">
        <h1>All Quests</h1>

        <?php if(empty($quests)): ?>
            <p>No quests available. <a href="create_quest.php">Create one now!</a></p>
        <?php else: ?>
            <div class="quests-grid">
                <?php foreach($quests as $q): ?>
                    <div class="quest-card">
                        <h3><?php echo htmlspecialchars($q['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($q['description'],0,100)) . '...'; ?></p>
                        <p class="author">Created by: <?php echo htmlspecialchars($q['username']); ?></p>
                        <a href="quest_details.php?id=<?php echo $q['quest_id']; ?>">View & Attempt</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>

