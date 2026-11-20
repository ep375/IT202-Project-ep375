<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['RepID'])) {
    header("Location: index.html");
    exit();
}

$repId = $_SESSION['RepID'];
$verifiedClient = null;

// Verify Client Form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_client'])) {
    $cFirst = trim($_POST['clientFirst'] ?? '');
    $cLast = trim($_POST['clientLast'] ?? '');
    $cId = trim($_POST['clientId'] ?? '');

    $stmt = mysqli_prepare($conn, "SELECT ClientID, FirstName, LastName FROM Clients WHERE ClientID = ? AND LOWER(FirstName) = LOWER(?) AND LOWER(LastName) = LOWER(?)");
    mysqli_stmt_bind_param($stmt, "iss", $cId, $cFirst, $cLast);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($res)) {
        $verifiedClient = $row;
    } else {
        echo "<script>
            if (confirm('CLIENT CANNOT BE FOUND. WOULD YOU LIKE TO RE-ENTER THE DATA? CHOOSE OK TO RE-ENTER THE DATA OR CANCEL TO BE REDIRECTED CREATE AN ACCOUNT FOR CLIENT.')) {
                window.location.href = 'book_move.php';
            } else {
                window.location.href = 'create_client.php';
            }
        </script>";
        exit();
    }
}

// Book Moving Event Form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_event'])) {
    $clientId = intval($_POST['clientId'] ?? 0);
    $moveDate = trim($_POST['moveDate'] ?? '');
    $streetNum = trim($_POST['streetNum'] ?? '');
    $streetName = trim($_POST['streetName'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $weight = floatval($_POST['weight'] ?? 0);
    $miles = floatval($_POST['miles'] ?? 0);
    $cost = floatval($_POST['cost'] ?? 0);

    // Generate a unique random MovingID (100 - 9999)
    $movingId = rand(100, 9999);
    $checkStmt = mysqli_prepare($conn, "SELECT MovingID FROM MovingEvents WHERE MovingID = ?");
    mysqli_stmt_bind_param($checkStmt, "i", $movingId);
    mysqli_stmt_execute($checkStmt);
    while (mysqli_fetch_assoc(mysqli_stmt_get_result($checkStmt))) {
        $movingId = rand(100, 9999);
        mysqli_stmt_execute($checkStmt);
    }

    $insert = mysqli_prepare($conn, "INSERT INTO MovingEvents (MovingID, ClientID, RepID, MoveStreetNumber, MoveStreetName, MoveCity, MoveState, MoveZipCode, MovingDate, TotalWeight, Miles, TotalCost) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($insert, "iiissssssddd", $movingId, $clientId, $repId, $streetNum, $streetName, $city, $state, $zip, $moveDate, $weight, $miles, $cost);

    if (mysqli_stmt_execute($insert)) {
        $_SESSION['LastMovingID'] = $movingId;
        echo "<script>
            alert('Moving Event Booked. Your Moving ID is: $movingId');
            if (confirm('Would you like to give Moving Instructions?')) {
                window.location.href = 'special_instructions.php';
            } else {
                window.location.href = 'book_move.php';
            }
        </script>";
        exit();
    } else {
        echo "<script>alert('Error booking moving event. Please verify your data and try again.'); window.location.href = 'book_move.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up - Book A Moving Event</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="page-wrapper">
    <?php if (!$verifiedClient): ?>
      <!-- STEP 1: VERIFY CLIENT FORM -->
      <div class="form-container">
        <h2>Moving On Up: Verify Client Form</h2>
        <form id="verifyClientForm" action="book_move.php" method="POST" novalidate>
          <input type="hidden" name="verify_client" value="1">

          <div class="form-group">
            <label for="clientFirst">Client's First Name:</label>
            <input type="text" id="clientFirst" name="clientFirst" placeholder="Example: John">
          </div>

          <div class="form-group">
            <label for="clientLast">Client's Last Name:</label>
            <input type="text" id="clientLast" name="clientLast" placeholder="Example: Smith">
          </div>

          <div class="form-group">
            <label for="clientId">Client's ID Number:</label>
            <input type="text" id="clientId" name="clientId" placeholder="Example: 1111">
          </div>

          <div class="button-group">
            <input type="submit" value="Submit">
          </div>
        </form>
      </div>

      <script>
        document.getElementById('verifyClientForm').addEventListener('submit', function(e) {
          e.preventDefault();
          const fName = document.getElementById('clientFirst');
          const lName = document.getElementById('clientLast');
          const cId = document.getElementById('clientId');

          [fName, lName, cId].forEach(el => el.classList.remove('highlight-error'));

          const nameRegex = /^[A-Za-z\s'-]+$/;
          if (!fName.value.trim() || !nameRegex.test(fName.value.trim())) {
            alert("Client's First Name is required and must contain valid letters.");
            fName.classList.add('highlight-error');
            return fName.focus();
          }
          if (!lName.value.trim() || !nameRegex.test(lName.value.trim())) {
            alert("Client's Last Name is required and must contain valid letters.");
            lName.classList.add('highlight-error');
            return lName.focus();
          }
          if (!/^\d{4}$/.test(cId.value.trim())) {
            alert("Client's ID Number must be 4 numeric digits.");
            cId.classList.add('highlight-error');
            return cId.focus();
          }
          this.submit();
        });
      </script>

    <?php else: ?>
      <!-- STEP 2: BOOK A MOVING EVENT FORM -->
      <div class="form-container">
        <h2>Moving On Up: Book A Moving Event Form</h2>
        <form id="bookEventForm" action="book_move.php" method="POST" novalidate>
          <input type="hidden" name="book_event" value="1">
          <input type="hidden" name="clientId" value="<?php echo htmlspecialchars($verifiedClient['ClientID']); ?>">

          <div class="form-group">
            <label for="moveDate">Date of Moving Event:</label>
            <input type="text" id="moveDate" name="moveDate" placeholder="Example: 2026-11-25 or May 7, 2026">
          </div>

          <div class="form-group">
            <label for="streetNum">Delivery Street Number:</label>
            <input type="text" id="streetNum" name="streetNum" placeholder="Example: 9">
          </div>

          <div class="form-group">
            <label for="streetName">Delivery Street Name:</label>
            <input type="text" id="streetName" name="streetName" placeholder="Example: Maple Road">
          </div>

          <div class="form-group">
            <label for="city">Delivery City:</label>
            <input type="text" id="city" name="city" placeholder="Example: Maplewood">
          </div>

          <div class="form-group">
            <label for="state">Delivery State:</label>
            <input type="text" id="state" name="state" placeholder="Example: NJ">
          </div>

          <div class="form-group">
            <label for="zip">Delivery Zip Code:</label>
            <input type="text" id="zip" name="zip" placeholder="Example: 07040">
          </div>

          <div class="form-group">
            <label for="weight">Delivery Weight (lbs):</label>
            <input type="text" id="weight" name="weight" placeholder="Example: 2500">
          </div>

          <div class="form-group">
            <label for="miles">Delivery Miles:</label>
            <input type="text" id="miles" name="miles" placeholder="Example: 35">
          </div>

          <div class="form-group">
            <label for="cost">Delivery Cost ($):</label>
            <input type="text" id="cost" name="cost" placeholder="Example: 3500">
          </div>

          <div class="button-group">
            <input type="submit" value="Submit">
          </div>
        </form>
      </div>

      <script>
        document.getElementById('bookEventForm').addEventListener('submit', function(e) {
          e.preventDefault();
          const moveDate = document.getElementById('moveDate');
          const streetNum = document.getElementById('streetNum');
          const streetName = document.getElementById('streetName');
          const city = document.getElementById('city');
          const state = document.getElementById('state');
          const zip = document.getElementById('zip');
          const weight = document.getElementById('weight');
          const miles = document.getElementById('miles');
          const cost = document.getElementById('cost');

          [moveDate, streetNum, streetName, city, state, zip, weight, miles, cost].forEach(el => el.classList.remove('highlight-error'));

          if (!moveDate.value.trim()) {
            alert("Date of Moving Event is required.");
            moveDate.classList.add('highlight-error');
            return moveDate.focus();
          }
          if (!/^\d+[A-Za-z0-9-]*$/.test(streetNum.value.trim())) {
            alert("Delivery Street Number is required and must start with numbers.");
            streetNum.classList.add('highlight-error');
            return streetNum.focus();
          }
          if (!streetName.value.trim()) {
            alert("Delivery Street Name is required.");
            streetName.classList.add('highlight-error');
            return streetName.focus();
          }
          if (!/^[A-Za-z\s'-]+$/.test(city.value.trim())) {
            alert("Delivery City is required and must contain valid letters.");
            city.classList.add('highlight-error');
            return city.focus();
          }
          if (!/^[A-Za-z\s]{2,20}$/.test(state.value.trim())) {
            alert("Delivery State is required (e.g., NJ).");
            state.classList.add('highlight-error');
            return state.focus();
          }
          if (!/^\d{5}(-\d{4})?$/.test(zip.value.trim())) {
            alert("Delivery Zip Code must be 5 numeric digits.");
            zip.classList.add('highlight-error');
            return zip.focus();
          }
          if (isNaN(weight.value.trim()) || Number(weight.value.trim()) <= 0) {
            alert("Delivery Weight must be a valid positive number.");
            weight.classList.add('highlight-error');
            return weight.focus();
          }
          if (isNaN(miles.value.trim()) || Number(miles.value.trim()) <= 0) {
            alert("Delivery Miles must be a valid positive number.");
            miles.classList.add('highlight-error');
            return miles.focus();
          }
          if (isNaN(cost.value.trim()) || Number(cost.value.trim()) <= 0) {
            alert("Delivery Cost must be a valid positive number.");
            cost.classList.add('highlight-error');
            return cost.focus();
          }

          if (confirm("You are about to REQUEST a Moving Event. Are you sure you want to do so?")) {
            this.submit();
          }
        });
      </script>
    <?php endif; ?>
  </div>
</body>
</html>