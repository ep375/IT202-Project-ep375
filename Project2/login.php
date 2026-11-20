<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $password = $_POST['password'] ?? '';
    $repId = trim($_POST['repId'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $emailConfirm = isset($_POST['emailConfirm']);
    $transaction = $_POST['transaction'] ?? 'search';

    if ($emailConfirm) {
        $stmt = mysqli_prepare($conn, "SELECT RepID, FirstName, LastName FROM MovingReps WHERE RepID = ? AND LOWER(FirstName) = LOWER(?) AND LOWER(LastName) = LOWER(?) AND Password = ? AND PhoneNumber = ? AND LOWER(Email) = LOWER(?)");
        mysqli_stmt_bind_param($stmt, "isssss", $repId, $firstName, $lastName, $password, $phone, $email);
    } else {
        $stmt = mysqli_prepare($conn, "SELECT RepID, FirstName, LastName FROM MovingReps WHERE RepID = ? AND LOWER(FirstName) = LOWER(?) AND LOWER(LastName) = LOWER(?) AND Password = ? AND PhoneNumber = ?");
        mysqli_stmt_bind_param($stmt, "issss", $repId, $firstName, $lastName, $password, $phone);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['RepID'] = $row['RepID'];
        $_SESSION['RepName'] = $row['FirstName'] . ' ' . $row['LastName'];

        $routes = [
            'search' => 'search_rep.php',
            'book' => 'book_move.php',
            'cancel' => 'cancel_move.php',
            'special' => 'special_instructions.php',
            'update_special' => 'update_instructions.php',
            'create_client' => 'create_client.php'
        ];

        $target = $routes[$transaction] ?? 'search_rep.php';
        echo "<script>alert('Welcome {$row['FirstName']} {$row['LastName']}!'); window.location.href = '$target';</script>";
        exit();
    } else {
        echo "<script>alert('Account for Moving Representative $firstName $lastName could not be found. Please check your credentials.'); window.location.href = 'index.html';</script>";
        exit();
    }
} else {
    header("Location: index.html");
    exit();
}
?>