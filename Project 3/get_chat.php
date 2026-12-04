<?php
require_once("connection9.php");

$listen_name = trim($_GET['name'] ?? '');

if ($listen_name === '') {
    echo "Please enter a valid name to listen to.";
    exit;
}

$stmt = mysqli_prepare($db, "SELECT CHAT_CONTENT FROM CHAT WHERE NAME = ?");
mysqli_stmt_bind_param($stmt, "s", $listen_name);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    echo $row['CHAT_CONTENT'];
} else {
    echo "User '" . $listen_name . "' not found in CHAT table.";
}

mysqli_stmt_close($stmt);
mysqli_close($db);
?>