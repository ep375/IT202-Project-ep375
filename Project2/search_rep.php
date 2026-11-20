<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['RepID'])) {
    header("Location: index.html");
    exit();
}

$repId = $_SESSION['RepID'];

$sql = "SELECT 
            r.FirstName AS RepFirstName, r.LastName AS RepLastName, r.RepID, 
            r.PhoneNumber AS RepPhone, r.Email AS RepEmail,
            c.FirstName AS ClientFirstName, c.LastName AS ClientLastName, c.ClientID,
            ci.StreetNumber, ci.StreetName, ci.City, ci.State, ci.ZipCode, ci.PhoneNumber AS ClientPhone,
            m.MoveStreetNumber, m.MoveStreetName, m.MoveCity, m.MoveState, m.MoveZipCode,
            m.TotalWeight, m.TotalCost, m.MovingDate, m.MovingID,
            s.Instructions
        FROM MovingReps r
        JOIN MovingEvents m ON r.RepID = m.RepID
        JOIN Clients c ON m.ClientID = c.ClientID
        JOIN ClientInfo ci ON c.ClientID = ci.ClientID
        LEFT JOIN SpecialInstructions s ON m.MovingID = s.MovingID
        WHERE r.RepID = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $repId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up - Representative Account Records</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="page-wrapper">
    <div class="table-container">
      <h2>Moving On Up - Representative Account &amp; Client Moves</h2>
      <table class="records-table">
        <thead>
          <tr>
            <th>Moving Rep First Name</th>
            <th>Moving Rep Last Name</th>
            <th>Moving Rep ID</th>
            <th>Moving Rep Phone</th>
            <th>Moving Rep Email</th>
            <th>Client First Name</th>
            <th>Client Last Name</th>
            <th>Client ID</th>
            <th>Client Street Number</th>
            <th>Client Street Name</th>
            <th>Client City</th>
            <th>Client State</th>
            <th>Client Zip Code</th>
            <th>Client Phone</th>
            <th>New Street Number</th>
            <th>New Street Name</th>
            <th>New City</th>
            <th>New State</th>
            <th>New Zip Code</th>
            <th>Weight (lbs)</th>
            <th>Cost ($)</th>
            <th>Date</th>
            <th>Instructions</th>
            <th>Moving ID</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['RepFirstName']); ?></td>
                <td><?php echo htmlspecialchars($row['RepLastName']); ?></td>
                <td><?php echo htmlspecialchars($row['RepID']); ?></td>
                <td><?php echo htmlspecialchars($row['RepPhone']); ?></td>
                <td><?php echo htmlspecialchars($row['RepEmail']); ?></td>
                <td><?php echo htmlspecialchars($row['ClientFirstName']); ?></td>
                <td><?php echo htmlspecialchars($row['ClientLastName']); ?></td>
                <td><?php echo htmlspecialchars($row['ClientID']); ?></td>
                <td><?php echo htmlspecialchars($row['StreetNumber']); ?></td>
                <td><?php echo htmlspecialchars($row['StreetName']); ?></td>
                <td><?php echo htmlspecialchars($row['City']); ?></td>
                <td><?php echo htmlspecialchars($row['State']); ?></td>
                <td><?php echo htmlspecialchars($row['ZipCode']); ?></td>
                <td><?php echo htmlspecialchars($row['ClientPhone']); ?></td>
                <td><?php echo htmlspecialchars($row['MoveStreetNumber']); ?></td>
                <td><?php echo htmlspecialchars($row['MoveStreetName']); ?></td>
                <td><?php echo htmlspecialchars($row['MoveCity']); ?></td>
                <td><?php echo htmlspecialchars($row['MoveState']); ?></td>
                <td><?php echo htmlspecialchars($row['MoveZipCode']); ?></td>
                <td><?php echo htmlspecialchars($row['TotalWeight']); ?></td>
                <td><?php echo htmlspecialchars($row['TotalCost']); ?></td>
                <td><?php echo htmlspecialchars($row['MovingDate']); ?></td>
                <td><?php echo htmlspecialchars($row['Instructions'] ?? 'None'); ?></td>
                <td><?php echo htmlspecialchars($row['MovingID']); ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="24">No moving events found for this Moving Representative.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>