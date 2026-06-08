<?php
session_start();
include('db.php');
if (!isset($_SESSION['username']) || ($_SESSION['role'] !== 'organizer' && $_SESSION['role'] !== 'participant' && $_SESSION['role'] !== 'admin')) {
  header("Location: lndex.php");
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
} else {
    header("Location: index.php");
    exit();
}


if (isset($_GET['delete']) && $_SESSION['role'] === 'admin') {
  $id = $_GET['delete'];
  mysqli_query($conn, "DELETE FROM MeetingReq WHERE ID=$id");
  header('Location: ' . $_SERVER['PHP_SELF']);
  exit();
}


if (isset($_POST['update']) && $_SESSION['role'] === 'admin') {
  $id = $_POST['id'];
  $fullname = $_POST['fullname'];
  $mobile = $_POST['mobile'];
  $specialist = $_POST['specialist'];
  $meeting_date = $_POST['meeting_date'];
  mysqli_query($conn, "UPDATE MeetingReq SET FullName='$fullname', Mobile='$mobile', Specialist='$specialist', PreferredDate='$meeting_date' WHERE ID=$id");
  header('Location: ' . $_SERVER['PHP_SELF']);
  exit();
}


$editData = null;
if (isset($_GET['edit']) && $_SESSION['role'] === 'admin') {
  $id = $_GET['edit'];
  $query = "SELECT * FROM MeetingReq WHERE ID=$id";
  $result = mysqli_query($conn, $query);
  if ($result) {
    $editData = mysqli_fetch_assoc($result);
  }
}
?>

<h2>Book a Meeting</h2>

<?php if ($_SESSION['role'] === 'admin' && $editData): ?>

<h3>Edit Meeting Request</h3>
<form action="" method="post">
  <input type="hidden" name="id" value="<?= $editData['ID'] ?>">
  <input type="text" name="fullname" value="<?= $editData['FullName'] ?>" placeholder="Full Name" required><br>
  <input type="text" name="mobile" value="<?= $editData['Mobile'] ?>" placeholder="Mobile" required><br>
  <input type="text" name="specialist" value="<?= $editData['Specialist'] ?>" placeholder="Specialist" required><br>
  <input type="date" name="meeting_date" value="<?= $editData['PreferredDate'] ?>" required><br>
  <input type="submit" name="update" value="Update Meeting">
  <a href="<?= $_SERVER['PHP_SELF'] ?>" style="margin-left: 10px;">Cancel</a>
</form>
<hr>
<?php endif; ?>

<table class="invisible">
<td class="invisible">
<form action="" method="post">
  <input type="text" name="fullname" placeholder="Full Name" required><br>
  <input type="text" name="mobile" placeholder="Mobile" required><br>
  <input type="text" name="specialist" placeholder="Specialist" required><br>
  <input type="date" name="meeting_date" required><br>
  <input type="submit" name="submit" value="Book Meeting">
</form>
</td class="invisible">

<td class="invisible">
<img src="common/booking_image.png" alt="Meeting Illustration" width="500px">
</td class="invisible">
</tr class="invisible">
</table class="invisible">

<?php
if (isset($_POST['submit'])) {
  $name = $_POST['fullname'];
  $mobile = $_POST['mobile'];
  $spec = $_POST['specialist'];
  $date = $_POST['meeting_date'];
  $query = "INSERT INTO MeetingReq (FullName, Mobile, Specialist, PreferredDate) VALUES ('$name', '$mobile', '$spec', '$date')";
  mysqli_query($conn, $query);
  echo "<p>Meeting booked successfully!</p>";
}
?>
<?php if ($_SESSION['role'] !== 'participant'): ?>

<h3>Meeting Requests</h3>
<table border="1" style="width: 100%; margin-top: 20px;">
  <tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Mobile</th>
    <th>Specialist</th>
    <th>Preferred Date</th>
    <?php if ($_SESSION['role'] === 'admin'): ?>
    <th>Actions</th>
    <?php endif; ?>
  </tr>
  <?php
  $result = mysqli_query($conn, "SELECT * FROM MeetingReq ORDER BY ID DESC");
  while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
      <td>{$row['ID']}</td>
      <td>{$row['FullName']}</td>
      <td>{$row['Mobile']}</td>
      <td>{$row['Specialist']}</td>
      <td>{$row['PreferredDate']}</td>";
      
      
      if ($_SESSION['role'] === 'admin') {
          echo "<td>
            <a href='?edit={$row['ID']}'>Edit</a> |
            <a href='?delete={$row['ID']}' onclick=\"return confirm('Delete this meeting request?')\">Delete</a>
          </td>";
      }
      
      echo "</tr>";
  }
  ?>
</table>
<?php endif; ?>

<?php include('common/footer.php'); ?>