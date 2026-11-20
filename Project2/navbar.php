<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['RepID'])) {
    header("Location: index.html");
    exit();
}
?>
<nav class="navbar">
  <a href="index.html" class="home-link">Home</a>
  <a href="search_rep.php">Search A Moving Representative's Account</a>
  <a href="book_move.php">Book a Client's Moving Event</a>
  <a href="cancel_move.php">Cancel A Client's Moving Event</a>
  <a href="special_instructions.php">Special Moving Instructions</a>
  <a href="update_instructions.php">Update Special Moving Instructions</a>
  <a href="create_client.php">Create A New Client's Account</a>
</nav>