<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['RepID'])) {
    header("Location: index.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientFirst = trim($_POST['clientFirst'] ?? '');
    $clientLast = trim($_POST['clientLast'] ?? '');
    $clientId = trim($_POST['clientId'] ?? '');

    // Check if ClientID already exists in Clients table
    $stmt = mysqli_prepare($conn, "SELECT ClientID FROM Clients WHERE ClientID = ?");
    mysqli_stmt_bind_param($stmt, "i", $clientId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_fetch_assoc($result)) {
        echo "<script>alert('Client Already Has an Account'); window.location.href = 'create_client.php';</script>";
        exit();
    } else {
        $insert = mysqli_prepare($conn, "INSERT INTO Clients (ClientID, FirstName, LastName) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($insert, "iss", $clientId, $clientFirst, $clientLast);

        if (mysqli_stmt_execute($insert)) {
            $_SESSION['NewClientID'] = $clientId;
            echo "<script>alert('Client Account Created. You will be redirected to a form to enter the Personal Information for the Client.'); window.location.href = 'create_client_info.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error creating client account. Please check your input.'); window.location.href = 'create_client.php';</script>";
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up - Create An Account</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="page-wrapper">
    <div class="form-container">
      <h2>Moving On Up: Create An Account</h2>
      <form id="createClientForm" action="create_client.php" method="POST" novalidate>
        <div class="form-group">
          <label for="clientFirst">Client's First Name:</label>
          <input type="text" id="clientFirst" name="clientFirst" placeholder="Example: John">
        </div>

        <div class="form-group">
          <label for="clientLast">Client's Last Name:</label>
          <input type="text" id="clientLast" name="clientLast" placeholder="Example: Doe">
        </div>

        <div class="form-group">
          <label for="clientId">Client's ID Number:</label>
          <input type="text" id="clientId" name="clientId" placeholder="Example: 4982">
        </div>

        <div class="button-group">
          <input type="submit" value="Submit">
        </div>
      </form>
    </div>
  </div>

  <script>
    document.getElementById('createClientForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const fName = document.getElementById('clientFirst');
      const lName = document.getElementById('clientLast');
      const cId = document.getElementById('clientId');

      [fName, lName, cId].forEach(el => el.classList.remove('highlight-error'));

      const nameRegex = /^[A-Za-z\s'-]+$/;
      if (!fName.value.trim() || !nameRegex.test(fName.value.trim())) {
        alert("Client's First Name is required and must contain only alphabetic characters.");
        fName.classList.add('highlight-error');
        return fName.focus();
      }

      if (!lName.value.trim() || !nameRegex.test(lName.value.trim())) {
        alert("Client's Last Name is required and must contain only alphabetic characters.");
        lName.classList.add('highlight-error');
        return lName.focus();
      }

      if (!/^\d{4}$/.test(cId.value.trim())) {
        alert("Client's ID Number must be exactly 4 numeric digits.");
        cId.classList.add('highlight-error');
        return cId.focus();
      }

      this.submit();
    });
  </script>
</body>
</html>