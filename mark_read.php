<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) exit;
$id = $_GET['id'];
$stmt = $conn->prepare("UPDATE notifications SET is_read=1 WHERE notification_id=? AND user_id=?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
header("Location: notifications.php");
