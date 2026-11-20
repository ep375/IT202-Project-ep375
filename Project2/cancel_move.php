<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['RepID'])) {
    header("Location: index.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movingId = trim($_POST['movingId'] ?? '');

    // Check if MovingID exists
    $stmt = mysqli_prepare($conn, "SELECT MovingID, ClientID, RepID FROM MovingEvents WHERE MovingID = ?");
    mysqli_stmt_bind_param($stmt, "i", $movingId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($res)) {
        $clientId =$row['ClientID'];
        $repId =$row['RepID'];

        // Delete associated special instructions first, then the moving event
        $delInst = mysqli_prepare($conn, "DELETE FROM SpecialInstructions WHERE MovingID = ?");
        mysqli_stmt_bind_param($delInst, "i", $movingId);
        mysqli_stmt_execute($delInst);

        $delMove = mysqli_prepare($conn, "DELETE FROM MovingEvents WHERE MovingID = ?");
        mysqli_stmt_bind_param($delMove, "i", $movingId);

        if (mysqli_stmt_execute($delMove)) {
            echo "<script>
                alert('Moving Event and Requested Instructions are Cancelled for Client ID: $clientId whose Moving Representative is: $repId and whose MovingID is:$movingId');
                window.location.href = 'cancel_move.php';
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('Moving ID Does not Exist for the Client. Please Check and Re-enter Moving ID.');
            window.location.href = 'cancel_move.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up - Cancel A Moving Event</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="page-wrapper">
    <div class="form-container">
      <h2>Moving On Up: Cancel A Moving Event Form</h2>
      <form id="cancelMoveForm" action="cancel_move.php" method="POST" novalidate>
        <div class="form-group">
          <label for="movingId">Client's Moving ID:</label>
          <input type="text" id="movingId" name="movingId" placeholder="Example: 5001">
        </div>

        <div class="button-group">
          <input type="submit" value="Submit">
        </div>
      </form>
    </div>
  </div>

  <script>
    document.getElementById('cancelMoveForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const movingId = document.getElementById('movingId');
      movingId.classList.remove('highlight-error');

      if (!/^\d+$/.test(movingId.value.trim())) {
        alert("Please enter a valid numeric Moving ID.");
        movingId.classList.add('highlight-error');
        return movingId.focus();
      }

      if (confirm("You are about to CANCEL this moving event. Canceling this moving event will also cancel any special instructions associated with the moving event. Are you sure you want to do so?")) {
        this.submit();
      }
    });
  </script>
</body>
</html>