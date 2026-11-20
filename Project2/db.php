<?php
$host = "sql1.njit.edu";
$user = "ep375";
$pass = "_!v_XqesmM;gBt1o>ve)";
$dbname = "ep375";

$conn = @mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    $host = "mysql01.arcs.njit.edu";
    $conn = mysqli_connect($host, $user, $pass, $dbname);
}

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>