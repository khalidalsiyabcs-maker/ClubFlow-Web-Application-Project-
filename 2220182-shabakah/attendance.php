<?php
session_start();
include('db.php');
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin'  && $_SESSION['role'] !== 'organizer' && $_SESSION['role'] !==  'participant' ) {
    exit();
}

if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
  if ($_SESSION['role'] === 'organizer') {
      include('common/header_org.php');
  } elseif ($_SESSION['role'] === 'participant') {
      include('common/header_par.php');
  } elseif ($_SESSION['role'] === 'admin') {
    include('common/header_admin.php');
  }  
} 
else {
  header("Location: index.php");
  exit();
}

$editData = null; 


if (isset($_POST['add'])&& $_SESSION['role'] !=='participant') {
  $fullname = $_POST['fullname'];
  $mobile = $_POST['mobile'];
  $specialist = $_POST['specialist'];
  mysqli_query($conn, "INSERT INTO Attendance (FullName, Mobile, Specialist) VALUES ('$fullname', '$mobile', '$specialist')");
  header('Location: attendance.php');
}


if (isset($_POST['update']) && $_SESSION['role'] === 'admin') {
  $id = $_POST['id'];
  $fullname = $_POST['fullname'];
  $mobile = $_POST['mobile'];
  $specialist = $_POST['specialist'];
  mysqli_query($conn, "UPDATE Attendance SET FullName='$fullname', Mobile='$mobile', Specialist='$specialist' WHERE ID=$id");
  header('Location: attendance.php');
}


if (isset($_GET['delete']) && $_SESSION['role'] === 'admin') {
  $id = $_GET['delete'];
  mysqli_query($conn, "DELETE FROM Attendance WHERE ID=$id");
  header('Location: attendance.php');
}

if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $query = "SELECT * FROM Attendance WHERE ID=$id";
  $result = mysqli_query($conn, $query);

  if (!$result) {
    die("Query failed: " . mysqli_error($conn));
  }

  $editData = mysqli_fetch_assoc($result);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>attendance</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2> Attendace </h2>
</body>
</html>

<?php if ($editData && $_SESSION['role'] === 'admin'): ?>

<h3>Edit Attendee</h3>
<form method="POST">
  <input type="hidden" name="id" value="<?= $editData['id'] ?>">
  <input type="text" name="fullname" value="<?= $editData['fullname'] ?>" required>
  <input type="text" name="mobile" value="<?= $editData['mobile'] ?>" required>
  <input type="text" name="specialist" value="<?= $editData['specialist'] ?>" required>
  <input type="submit" name="update" value="Update Attendee">
</form>
<?php else: ?>
  <section class="attendance-note">
  <h3>Keep Your Attendance Updated</h3>
</section>

<?php if ($_SESSION['role'] === 'admin'): ?>
<table class="invisible" >
<td class="invisible">
<h3>New Attendee</h3>
<form method="POST">
  <input class="input-attendance" type="text" name="fullname" placeholder="Full Name" required>
  <input class="input-attendance" type="text" name="mobile" placeholder="Mobile" required>
  <input class="input-attendance" type="text" name="specialist" placeholder="Specialist" required>
  <input class="input-attendance" type="submit" name="add" value="Add Attendee">
</form>
</td class="invisible">

<td class="invisible"style="text-align: center; vertical-align: middle; ">
<img  class="Attendance-image" src="common/ATTENDANCE.png" alt="Meeting Illustration" width="600px";>
</td class="invisible">
</tr class="invisible">
</table class="invisible">
<?php elseif ($_SESSION['role']== 'organizer'): ?>

<table class="invisible" >
<td class="invisible">
<h3>New Attendee</h3>
<form method="POST">
  <input class="input-attendance" type="text" name="fullname" placeholder="Full Name" required>
  <input class="input-attendance" type="text" name="mobile" placeholder="Mobile" required>
  <input class="input-attendance" type="text" name="specialist" placeholder="Specialist" required>
  <input class="input-attendance" type="submit" name="add" value="Add Attendee">
</form>
</td class="invisible">

<td class="invisible"style="text-align: center; vertical-align: middle; ">
<img  class="Attendance-image" src="common/ATTENDANCE.png" alt="Meeting Illustration" width="600px";>
</td class="invisible">
</tr class="invisible">
</table class="invisible">

<?php endif; ?>

<?php endif; ?>

<h3>Attendee List</h3>
<table border="1">
  <tr><th>ID</th><th>Full Name</th><th>Mobile</th><th>Specialist</th><th>Actions</th></tr>
<?php
$result = mysqli_query($conn, "SELECT * FROM Attendance");
 while ($row = mysqli_fetch_assoc($result)) {
  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['fullname']}</td>
    <td>{$row['mobile']}</td>
    <td>{$row['specialist']}</td>
    <td>";
    
  
  if ($_SESSION['role'] === 'admin') {
    echo "<a href='attendance.php?edit={$row['id']}'>Edit</a> |
          <a href=\"attendance.php?delete={$row['id']}\" onclick=\"return confirm('Delete this attendee?')\">Delete</a>";
  } else {
    echo "View Only";
  }
  
  echo "</td>
  </tr>";
}
?>
</table>

<?php include('common/footer.php'); ?>