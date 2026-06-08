<?php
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

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Shabakah website</title>
    <s> <link rel="stylesheet" href="style.css"></s>
</head>
<body>

    <h2>welcome to Shabakah Where ideas connect</h2>
    
<table class="invisible">
    <td class="invisible">
        <section>
        <h3>About the Project</h3>

        <div style="text-align: justify;">
            <p>
            Shabakah is a modern, web-based 
            meeting management application designed to<br>
            streamline the way organizations schedule,
            manage, and track meetings.Built with<br> usability and
            efficiency in mind,Shabakah offers a
            centralized platform where users<br> can easily book meetings, manage
            attendance, and keep track of upcoming
            events<br> with role-based access tailored for
            administrators, staff, and guests.
            </p>
        </div>
    </section>
    <section>
        <h3>Key Features</h3>
                <ul>
                <li>📅 Schedule upcoming meetings with ease</li>
                <li>✅ Track attendance records for all events and meetings</li>
                <li>📍 Book meeting rooms with real-time availability</li>
                <li>🔔 Get instant reminders and notifications for upcoming events</li>
                </ul>
    </section>
    <section>
    <h3>Who Is It For?</h3>
    <div style="text-align: justify;">

        <p>for teams and organizations that need a simple and efficient way to manage meetings.<br>
             It's ideal for schools, universities, companies, government offices, and nonprofits—<br>
             anyone who wants to organize meetings, track attendance, and keep schedules clear.With<br>
             role-based access, Shabakah fits both small teams and large organizations, making meeting<br>
             coordination smooth and professional.</p>
  </section>

  </td class="invisible">

 <td class="invisible">

    <video  autoplay muted loop src="common/home-page-video.mp4" width="600"></video>


    </td class="invisible">
    </tr class="invisible">
</table class="invisible">
    <?php include('common/footer.php'); ?>
</body>
</html>