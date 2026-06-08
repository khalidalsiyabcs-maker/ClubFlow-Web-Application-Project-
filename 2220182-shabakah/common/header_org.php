<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shabakah</title>
  <s> <link rel="stylesheet" href="style.css"></s>
</head>
<body>
  <header>
  <p style="float:right; margin-right: 20px;">👤 Welcome, (<?= $_SESSION['role'] ?>)</p>
  <img class="shabakah-logo"src="common/logo-shabakah.png" alt="MeetEase Logo" height="88"  >
    <h1>Shabakah</h1>
    <p class="tagline">Your Link to Smart Living</p>
    <nav style=" display: flex; padding-top: 30px; justify-content: center; align-items: center; margin:center ;">
      <a href="home_page.php">Home</a>
      <a href="attendance.php">Managing Meeting Attendance</a>
      <a href="Booking.php">Booking</a>
      <a href="upcoming Meetings.php">View Upcoming meetinges</a>
      <a href="logout.php">logout</a>
    </nav>
  </header>
  <main>
