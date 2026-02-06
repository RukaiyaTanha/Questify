<?php
session_start();
require 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Get quest ID
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: quests.php");
    exit;
}
$currentPage = 'quest_details';
$quest_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$message = '';

// Fetch quest details
$stmt = $conn->prepare("SELECT q.*, u.username FROM quests q JOIN users u ON q.creator_id = u.user_id WHERE q.quest_id = ?");
$stmt->bind_param("i", $quest_id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows == 0){
    die("Quest not found!");
}
$quest = $result->fetch_assoc();

if(isset($_POST['submit_answer'])){
    $answer = trim($_POST['answer']);

    if($user_id == $quest['creator_id']){
        $message = "You cannot attempt your own quest!";
    } elseif($answer == ''){
        $message = "Please enter your answer!";
    } else {
        // Check if user already attempted
        $check = $conn->prepare("SELECT * FROM quest_attempts WHERE quest_id=? AND user_id=?");
        $check->bind_param("ii", $quest_id, $user_id);
        $check->execute();
        $resCheck = $check->get_result();

        if($resCheck->num_rows > 0){
            $message = "You have already attempted this quest!";
        } else {
            // Insert attempt with score=0 and status=pending
            $insert = $conn->prepare("INSERT INTO quest_attempts (quest_id, user_id, answer, score, status) VALUES (?, ?, ?, 0, 'pending')");
            $insert->bind_param("iis", $quest_id, $user_id, $answer);
            if($insert->execute()){
                $message = "Quest submitted! Your answer is pending review.";
                // Notify the quest creator to review the attempt
$creator_id = $quest['creator_id']; // who made the quest
$user_name = $_SESSION['username'];

$msg = "$user_name has submitted an attempt for your quest: '{$quest['title']}'. Review it!";
$stmtNotif = $conn->prepare("INSERT INTO notifications (user_id, sender_id, type, quest_id, message) VALUES (?, ?, 'attempt', ?, ?)");
$stmtNotif->bind_param("iiis", $creator_id, $user_id, $quest_id, $msg);
$stmtNotif->execute();

            } else {
                $message = "Failed to submit your quest.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($quest['title']); ?> - Quest Details</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/quest_details.css">
    <script src="assets/js/quest_details.js" defer></script>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg'><text y='32' font-size='32'>🛡️</text></svg>">
</head>
</head>
<body>
<div class="dashboard-container">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
            <?php include 'topbar.php'; ?>

    <!-- Main content -->
    <main class="main-content">
        <h1><?php echo htmlspecialchars($quest['title']); ?></h1>
        <p class="description"><?php echo nl2br(htmlspecialchars($quest['description'])); ?></p>
        <p class="author">Created by: <?php echo htmlspecialchars($quest['username']); ?></p>
        <p class="difficulty">Difficulty: <?php echo htmlspecialchars($quest['difficulty']); ?></p>
        <p class="created-at">Created at: <?php echo date("d M Y, H:i", strtotime($quest['created_at'])); ?></p>

        <div id="message"><?php if($message) echo $message; ?></div>

        <form method="POST" class="attempt-form" id="attemptForm">
            <label for="answer">Your Answer / Completion Notes:</label>
            <textarea name="answer" id="answer" placeholder="Type your answer here..." required></textarea>
            <button type="submit" name="submit_answer">Submit Quest</button>
        </form>
    </main>
</div>
</div>
</body>
</html>

