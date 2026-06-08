<?php
include('db.php');
session_start();


$conn = new mysqli("localhost", "root", "", "meeting_db");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        echo "<p style='color:red;'>❌ Please fill in all fields.</p>";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            
            if ($password === $user['password']) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                
                switch ($user['role']) {
                    case 'admin':
                        header("Location: home_page.php");
                        break;
                    case 'organizer':
                        header("Location: home_page.php");
                        break;
                    case 'participant':
                        header("Location: home_page.php");
                        break;
                }
                exit();
            } else {
                echo "<p style='color:red;'>❌ Incorrect password.</p>";
            }
        } else {
            echo "<p style='color:red;'>❌ User not found.</p>";
        }

        $stmt->close();
    }
}

$conn->close();
?>



2/2