<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: my_quests.php");
    exit;
}

$currentPage = 'my_quests';

$user_id  = $_SESSION['user_id'];
$quest_id = (int) $_GET['id'];
$message  = '';

/* fetch quest and verify ownership */
$stmt = $conn->prepare(
    "SELECT * FROM quests WHERE quest_id=? AND creator_id=?"
);
$stmt->bind_param("ii", $quest_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    header("Location: my_quests.php");
    exit;
}

$quest = $result->fetch_assoc();

/* handle update */
if(isset($_POST['update'])){
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $difficulty  = $_POST['difficulty'];

    if($title === '' || $description === '' || $difficulty === ''){
        $message = "All fields are required.";
    } else {
        $update = $conn->prepare(
            "UPDATE quests
             SET title=?, description=?, difficulty=?
             WHERE quest_id=? AND creator_id=?"
        );
        $update->bind_param(
            "sssii",
            $title,
            $description,
            $difficulty,
            $quest_id,
            $user_id
        );

if($update->execute()){
    $message = "Quest updated successfully.";

    $quest['title']       = $title;
    $quest['description'] = $description;
    $quest['difficulty']  = $difficulty;

    /* ---------- NOTIFY USERS WHO ATTEMPTED ---------- */
    $editor_id   = $_SESSION['user_id'];
    $editor_name = $_SESSION['username'];

    $users = $conn->prepare("
        SELECT DISTINCT user_id
        FROM quest_attempts
        WHERE quest_id = ?
    ");
    $users->bind_param("i", $quest_id);
    $users->execute();
    $resUsers = $users->get_result();

    while($u = $resUsers->fetch_assoc()){
        if($u['user_id'] == $editor_id) continue;

        $msg = "$editor_name updated a quest you attempted. Please check the changes.";
        $stmtN = $conn->prepare("
            INSERT INTO notifications (user_id, sender_id, type, quest_id, message)
            VALUES (?, ?, 'quest_updated', ?, ?)
        ");
        $stmtN->bind_param(
            "iiis",
            $u['user_id'],
            $editor_id,
            $quest_id,
            $msg
        );
        $stmtN->execute();
    }
    /* ------------------------------------------------ */

} else {
    $message = "Update failed.";
}

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Quest - Quest Manager</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/create_quest.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg'><text y='32' font-size='32'>✏️</text></svg>">
</head>
<body>

<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
            <?php include 'topbar.php'; ?>

    <main class="main-content">
        <h1>Edit Quest</h1>

        <?php if($message): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST" class="create-quest-form">
            <label>Quest Title</label>
            <input
                type="text"
                name="title"
                value="<?php echo htmlspecialchars($quest['title']); ?>"
                required
            >

            <label>Description</label>
            <textarea
                name="description"
                required
            ><?php echo htmlspecialchars($quest['description']); ?></textarea>

            <label>Difficulty</label>
            <select name="difficulty" required>
                <option value="Easy"   <?php if($quest['difficulty']=='Easy')   echo 'selected'; ?>>Easy</option>
                <option value="Medium" <?php if($quest['difficulty']=='Medium') echo 'selected'; ?>>Medium</option>
                <option value="Hard"   <?php if($quest['difficulty']=='Hard')   echo 'selected'; ?>>Hard</option>
            </select>

            <button type="submit" name="update">Update Quest</button>
            <a href="my_quests.php" class="back-link">Cancel</a>
        </form>
    </main>
</div>
</div>
</body>
</html>
