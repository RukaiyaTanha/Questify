<?php
session_start();
require 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
$currentPage = 'create';
$message = '';

if(isset($_POST['create'])){
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $difficulty = $_POST['difficulty'];
    $user_id = $_SESSION['user_id'];

    if($title == '' || $description == '' || $difficulty == ''){
        $message = "Please fill in all fields!";
    } else {
        $stmt = $conn->prepare("INSERT INTO quests (title, description, difficulty, creator_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $description, $difficulty, $user_id);
        if($stmt->execute()){
            $message = "Quest created successfully!";
            // Get inserted quest ID
$quest_id = $conn->insert_id;

// Get creator info
$creator_id = $_SESSION['user_id'];
$creator_name = $_SESSION['username'];

// Notify all other users about the new quest
$users = $conn->query("SELECT user_id FROM users WHERE user_id != $creator_id");
while($u = $users->fetch_assoc()){
    $msg = "$creator_name has created a new quest: '$title'. Attempt it to earn points!";
    $stmtNotif = $conn->prepare("INSERT INTO notifications (user_id, sender_id, type, quest_id, message) VALUES (?, ?, 'new_quest', ?, ?)");
    $stmtNotif->bind_param("iiis", $u['user_id'], $creator_id, $quest_id, $msg);
    $stmtNotif->execute();
}

            // Optionally clear form
            $title = $description = '';
        } else {
            $message = "Failed to create quest!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Quest - Quest Manager</title>

    <!-- shared layout -->
    <link rel="stylesheet" href="assets/css/dashboard.css">

    <!-- page specific -->
    <link rel="stylesheet" href="assets/css/create_quest.css">
    <script src="assets/js/create_quest.js" defer></script>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg'><text y='32' font-size='32'>✏️</text></svg>">
</head>
<body>

<div class="dashboard-container">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
            <?php include 'topbar.php'; ?>

    <!-- Main content -->
    <main class="main-content">

        <div class="create-quest-container">
            <h1>Create a New Quest</h1>

            <?php if($message): ?>
                <p class="message"><?php echo $message; ?></p>
            <?php endif; ?>

            <form method="POST" class="create-quest-form">
                <label for="title">Quest Title</label>
                <input type="text"
                       name="title"
                       id="title"
                       placeholder="Enter quest title"
                       value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>"
                       required>

                <label for="description">Description</label>
                <textarea name="description"
                          id="description"
                          placeholder="Describe the quest"
                          required><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>

                <label for="difficulty">Difficulty</label>
                <select name="difficulty" id="difficulty" required>
                    <option value="" disabled selected>Select difficulty</option>
                    <option value="Easy" <?php if(isset($difficulty) && $difficulty=='Easy') echo 'selected'; ?>>Easy</option>
                    <option value="Medium" <?php if(isset($difficulty) && $difficulty=='Medium') echo 'selected'; ?>>Medium</option>
                    <option value="Hard" <?php if(isset($difficulty) && $difficulty=='Hard') echo 'selected'; ?>>Hard</option>
                </select>

                <button type="submit" name="create">Create Quest</button>
            </form>
        </div>

    </main>
</div>
</div>
</body>
</html>
