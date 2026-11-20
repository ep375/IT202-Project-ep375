<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['RepID'])) {
    header("Location: index.html");
    exit();
}

$prefillMovingId = $_SESSION['UpdateMovingID'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movingId = trim($_POST['movingId'] ?? '');
    $newInstructions = trim($_POST['instructions'] ?? '');

    // Check if Moving Event exists
    $checkMove = mysqli_prepare($conn, "SELECT MovingID FROM MovingEvents WHERE MovingID = ?");
    mysqli_stmt_bind_param($checkMove, "i", $movingId);
    mysqli_stmt_execute($checkMove);
    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($checkMove))) {
        echo "<script>
            alert('Moving event cannot be found. Please check the Moving ID and re-enter valid data.');
            window.location.href = 'update_instructions.php';
        </script>";
        exit();
    }

    // Check existing instructions and append new instructions 
    $checkInst = mysqli_prepare($conn, "SELECT Instructions FROM SpecialInstructions WHERE MovingID = ?");
    mysqli_stmt_bind_param($checkInst, "i", $movingId);
    mysqli_stmt_execute($checkInst);
    $instRes = mysqli_stmt_get_result($checkInst);

    if ($row = mysqli_fetch_assoc($instRes)) {
        $combined = $row['Instructions'] . "; " . $newInstructions;
        $update = mysqli_prepare($conn, "UPDATE SpecialInstructions SET Instructions = ? WHERE MovingID = ?");
        mysqli_stmt_bind_param($update, "si", $combined, $movingId);
        $ok = mysqli_stmt_execute($update);
    } else {
        $insert = mysqli_prepare($conn, "INSERT INTO SpecialInstructions (MovingID, Instructions) VALUES (?, ?)");
        mysqli_stmt_bind_param($insert, "is", $movingId, $newInstructions);
        $ok = mysqli_stmt_execute($insert);
    }

    if ($ok) {
        unset($_SESSION['UpdateMovingID']);
        echo "<script>
            alert('Client Addition Services Updated.');
            window.location.href = 'update_instructions.php';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Error updating special instructions. Please check your data.');
            window.location.href = 'update_instructions.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up - Update Special Instructions</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="page-wrapper">
    <div class="form-container">
      <h2>Moving On Up: Update Special Instructions Form</h2>
      <form id="updateInstForm" action="update_instructions.php" method="POST" novalidate>
        <div class="form-group">
          <label for="movingId">Client's Moving ID:</label>
          <input type="text" id="movingId" name="movingId" value="<?php echo htmlspecialchars($prefillMovingId); ?>" placeholder="Example: 5001">
        </div>

        <div class="form-group">
          <label for="instructions">Update Special Instructions Needed:</label>
          <input type="text" id="instructions" name="instructions" placeholder="Example: Extra Bubble Wrap and Boxes">
        </div>

        <div class="button-group">
          <input type="submit" value="Submit">
        </div>
      </form>
    </div>
  </div>

  <script>
    document.getElementById('updateInstForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const movingId = document.getElementById('movingId');
      const instructions = document.getElementById('instructions');

      [movingId, instructions].forEach(el => el.classList.remove('highlight-error'));

      if (!/^\d+$/.test(movingId.value.trim())) {
        alert("Please enter a valid numeric Moving ID.");
        movingId.classList.add('highlight-error');
        return movingId.focus();
      }

      if (!instructions.value.trim()) {
        alert("Update Special Instructions field cannot be empty.");
        instructions.classList.add('highlight-error');
        return instructions.focus();
      }

      if (confirm("You are about to UPDATE the Special Instructions of the Client. Are you sure you want to do so?")) {
        this.submit();
      }
    });
  </script>
</body>
</html>