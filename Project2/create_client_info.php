<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['RepID'])) {
    header("Location: index.html");
    exit();
}

$newClientId = $_SESSION['NewClientID'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientId = trim($_POST['clientId'] ?? '');
    $streetNum = trim($_POST['streetNum'] ?? '');
    $streetName = trim($_POST['streetName'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Check if ClientInfo already exists for this ClientID
    $check = mysqli_prepare($conn, "SELECT ClientID FROM ClientInfo WHERE ClientID = ?");
    mysqli_stmt_bind_param($check, "i", $clientId);
    mysqli_stmt_execute($check);
    if (mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
        echo "<script>alert('Personal information already exists for this Client ID.'); window.location.href = 'create_client_info.php';</script>";
        exit();
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO ClientInfo (ClientID, StreetNumber, StreetName, City, State, ZipCode, PhoneNumber) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issssss", $clientId, $streetNum, $streetName, $city, $state, $zip, $phone);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Client Information Record Created.'); window.location.href = 'create_client_info.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error creating Client Information Record. Make sure the Client ID exists.'); window.location.href = 'create_client_info.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up - Create Client Information Record</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="page-wrapper">
    <div class="form-container">
      <h2>Moving On Up: Create Client Information Record Form</h2>
      <form id="clientInfoForm" action="create_client_info.php" method="POST" novalidate>
        <input type="hidden" id="clientId" name="clientId" value="<?php echo htmlspecialchars($newClientId); ?>">

        <div class="form-group">
          <label for="streetNum">Client Street Number:</label>
          <input type="text" id="streetNum" name="streetNum" placeholder="1600">
        </div>

        <div class="form-group">
          <label for="streetName">Client Street Name:</label>
          <input type="text" id="streetName" name="streetName" placeholder="Maple Street">
        </div>

        <div class="form-group">
          <label for="city">Client City:</label>
          <input type="text" id="city" name="city" placeholder="Newark">
        </div>

        <div class="form-group">
          <label for="state">Client State:</label>
          <input type="text" id="state" name="state" placeholder="NJ">
        </div>

        <div class="form-group">
          <label for="zip">Client Zip Code:</label>
          <input type="text" id="zip" name="zip" placeholder="07102">
        </div>

        <div class="form-group">
          <label for="phone">Client Phone Number:</label>
          <input type="text" id="phone" name="phone" placeholder="555-555-5555">
        </div>

        <div class="button-group">
          <input type="submit" value="Submit">
        </div>
      </form>
    </div>
  </div>

  <script>
    document.getElementById('clientInfoForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const streetNum = document.getElementById('streetNum');
      const streetName = document.getElementById('streetName');
      const city = document.getElementById('city');
      const state = document.getElementById('state');
      const zip = document.getElementById('zip');
      const phone = document.getElementById('phone');

      [streetNum, streetName, city, state, zip, phone].forEach(el => el.classList.remove('highlight-error'));

      if (!/^\d+[A-Za-z0-9-]*$/.test(streetNum.value.trim())) {
        alert("Client Street Number is required and must start with numbers.");
        streetNum.classList.add('highlight-error');
        return streetNum.focus();
      }

      if (!streetName.value.trim()) {
        alert("Client Street Name is required.");
        streetName.classList.add('highlight-error');
        return streetName.focus();
      }

      if (!/^[A-Za-z\s'-]+$/.test(city.value.trim())) {
        alert("Client City is required and must contain valid letters.");
        city.classList.add('highlight-error');
        return city.focus();
      }

      if (!/^[A-Za-z\s]{2,20}$/.test(state.value.trim())) {
        alert("Client State is required (e.g., NJ or New Jersey).");
        state.classList.add('highlight-error');
        return state.focus();
      }

      if (!/^\d{5}(-\d{4})?$/.test(zip.value.trim())) {
        alert("Client Zip Code must be 5 digits (e.g., 07102).");
        zip.classList.add('highlight-error');
        return zip.focus();
      }

      if (!/^\d{3}[-\s]\d{3}[-\s]\d{4}$/.test(phone.value.trim())) {
        alert("Client Phone Number must be 10 digits (e.g., 555-555-5555).");
        phone.classList.add('highlight-error');
        return phone.focus();
      }

      this.submit();
    });
  </script>
</body>
</html>