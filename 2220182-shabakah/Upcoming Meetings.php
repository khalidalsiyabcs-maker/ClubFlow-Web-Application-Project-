<<?php
include('db.php');
session_start();


if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'organizer') {
        include('common/header_org.php');
    } elseif ($_SESSION['role'] === 'participant') {
        include('common/header_par.php');
    } elseif ($_SESSION['role'] === 'admin') {
        include('common/header_admin.php');
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<style>
    table, th, td {
  border:0px solid black;
}

</style>

<?php
if (!isset($_SESSION['username'])) {

exit();
}

$conn = new mysqli("localhost", "root", "", "meeting_db");
$result = $conn->query("SELECT * FROM upcoming");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upcoming meetinges - BP meetting Management</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Upcoming meetinges</h2>
  <p class="volunteer-highlight">📅 Stay informed about community events and find your next opportunity to make an impact!</p>

  <table>
    <tr>
      <th>Event Title</th>
      <th>Day</th>
      <th>Date</th>
      <th>Location</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['MeetingTitle']) ?></td>
      <td><?= htmlspecialchars($row['Day']) ?></td>
      <td><?= htmlspecialchars($row['Date']) ?></td>
      <td><?= htmlspecialchars($row['Location']) ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include('common/footer.php'); ?>


</body>
</html>
