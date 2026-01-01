<?php
session_start();
include 'db.php';

$session_id = session_id();
$stmt = $conn->prepare("DELETE FROM chat_history WHERE session_id = ?");
$stmt->bind_param("s", $session_id);
$stmt->execute();

header("Location: index.php");
exit;
