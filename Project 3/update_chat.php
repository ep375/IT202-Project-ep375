<?php
require_once("connection9.php");

$name = trim($_POST['name'] ?? '');
$password = trim($_POST['password'] ?? '');
$content = $_POST['content'] ?? '';

if ($name === '' || $password === '') {
    echo "WARNING: Please enter both a valid Name and Password.";
    exit;
}

// Verify credentials
$check = mysqli_prepare($db, "SELECT NAME FROM CHAT WHERE NAME = ? AND PASSWORD = ?");
mysqli_stmt_bind_param($check, "ss", $name, $password);
mysqli_stmt_execute($check);
$res = mysqli_stmt_get_result($check);

if (mysqli_num_rows($res) === 0) {
    // Zero matching rows -> send warning back to the <span>
    echo "WARNING: Invalid Name or Password (0 rows affected).";
} else {
    // Valid creds -> update CHAT_CONTENT
    $update = mysqli_prepare($db, "UPDATE CHAT SET CHAT_CONTENT = ? WHERE NAME = ? AND PASSWORD = ?");
    mysqli_stmt_bind_param($update, "sss", $content, $name, $password);
    mysqli_stmt_execute($update);
    mysqli_stmt_close($update);
    echo ""; // Clear warning on success
}

mysqli_stmt_close($check);
mysqli_close($db);
?>