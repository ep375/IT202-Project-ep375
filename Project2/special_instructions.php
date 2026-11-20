<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['RepID'])) {
    header("Location: index.html");
    exit();
}

$prefillMovingId = $_SESSION['LastMovingID'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movingId = trim($_POST['movingId'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');

    // Check if Moving Event booking exists
    $checkMove = mysqli_prepare($conn, "SELECT MovingID FROM MovingEvents WHERE MovingID = ?");
    mysqli_stmt_bind_param($checkMove, "i", $movingId);
    mysqli_stmt_execute($checkMove);
    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($checkMove))) {
        echo "<script>
            alert('MOVING INFORMATION CANNOT BE FOUND. RECHECK DATA ENTERED OTHERWISE YOU NEED TO MAKE SURE THE CLIENT HAS BOOK AN EVENT.');
            window.location.href = 'special_instructions.php';
        </script>";
        exit();
    }

    // Check if Special Instructions already exist for this MovingID
    $checkInst = mysqli_prepare($conn, "SELECT InstructionID FROM SpecialInstructions WHERE MovingID = ?");
    mysqli_stmt_bind_param($checkInst, "i", $movingId);
    mysqli_stmt_execute($checkInst);
    if (mysqli_fetch_assoc(mysqli_stmt_get_result($checkInst))) {
        $_SESSION['UpdateMovingID'] = $movingId;
        echo "<script>
            alert('SPECIAL INSTRUCTIONS ALREADY EXIST. YOU WILL BE RE-ROUTED TO UPDATE PAGE');
            window.location.href = 'update_instructions.php';
        </script>";
        exit();
    }

    // Add Special Instructions
    $insert = mysqli_prepare($conn, "INSERT INTO SpecialInstructions (MovingID, Instructions) VALUES (?, ?)");
    mysqli_stmt_bind_param($insert, "is", $movingId, $instructions);

    if (mysqli_stmt_execute($insert)) {
        unset($_SESSION['LastMovingID']);
        echo "<script>
            alert('Special Instructions were added to your Moving Event.');
            window.location.href = 'special_instructions.php';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Error adding special instructions. Please check your data.');
            window.location.href = 'special_instructions.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up - Request Special Instructions</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="page-wrapper">
    <div class="form-container">
      <h2>Moving On Up: Request Special Instructions Form</h2>
      <form id="specialInstForm" action="special_instructions.php" method="POST" novalidate>
        <div class="form-group">
          <label for="movingId">Client's Moving ID:</label>
          <input type="text" id="movingId" name="movingId" value="<?php echo htmlspecialchars($prefillMovingId); ?>" placeholder="Example: 5001">
        </div>

        <div class="form-group">
          <label for="instructions">Special Instructions:</label>
          <input type="text" id="instructions" name="instructions" placeholder="Example: Extra Bubble wrap">
        </div>

        <div class="button-group">
          <input type="submit" value="Submit">
        </div>
      </form>
    </div>
  </div>

  <script>
    document.getElementById('specialInstForm').addEventListener('submit', function(e) {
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
        alert("Special Instructions field cannot be empty.");
        instructions.classList.add('highlight-error');
        return instructions.focus();
      }

      if (confirm("You are about to REQUEST Special Instructions for your Client. Are you sure you want to do so?")) {
        this.submit();
      }
    });
  </script>
</body>
</html>