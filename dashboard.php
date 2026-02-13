<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
    <div class="card">
        <h1>Welcome, <?php echo $_SESSION["name"]; ?> 👋</h1>
        <p>We’re here to support your mental well-being 💙</p>
        <p>You are logged in as <b><?php echo $_SESSION["role"]; ?></b></p>

        <div style="margin-top:20px;">
            <a href="resources.php" class="btn">Mental Health Resources</a><br><br>
            <a href="appointment.php" class="btn">Book Appointment</a><br><br>
            <a href="logout.php" class="btn logout">Logout</a>
        </div>
    </div>
</div>

</body>
</html>
