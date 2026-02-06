<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['quest_id'])) {
    header("Location: my_quests.php");
    exit;
}

$user_id  = $_SESSION['user_id'];
$quest_id = (int) $_POST['quest_id'];

/* fetch quest info + verify ownership */
$q = $conn->prepare(
    "SELECT title FROM quests WHERE quest_id=? AND creator_id=?"
);
$q->bind_param("ii", $quest_id, $user_id);
$q->execute();
$res = $q->get_result();

if ($res->num_rows === 0) {
    header("Location: my_quests.php");
    exit;
}

$quest = $res->fetch_assoc();
$creator_name = $_SESSION['username'];

/* fetch users who attempted this quest */
$users = $conn->prepare("
    SELECT DISTINCT user_id
    FROM quest_attempts
    WHERE quest_id=?
");
$users->bind_param("i", $quest_id);
$users->execute();
$resUsers = $users->get_result();

/* insert notifications */
while ($u = $resUsers->fetch_assoc()) {
    if ($u['user_id'] == $user_id) continue;

    $msg = $creator_name . " deleted the quest '" . $quest['title'] . "'.";

    $stmtN = $conn->prepare("
        INSERT INTO notifications (user_id, sender_id, type, quest_id, message)
        VALUES (?, ?, 'quest_deleted', ?, ?)
    ");
    $stmtN->bind_param(
        "iiis",
        $u['user_id'],
        $user_id,
        $quest_id,
        $msg
    );
    $stmtN->execute();
}

/* delete attempts first (FK safety) */
$delA = $conn->prepare("DELETE FROM quest_attempts WHERE quest_id=?");
$delA->bind_param("i", $quest_id);
$delA->execute();

/* delete quest */
$delQ = $conn->prepare(
    "DELETE FROM quests WHERE quest_id=? AND creator_id=?"
);
$delQ->bind_param("ii", $quest_id, $user_id);
$delQ->execute();

header("Location: my_quests.php");
exit;
