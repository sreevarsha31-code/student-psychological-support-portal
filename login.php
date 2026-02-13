<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row["password"])) {

            $_SESSION["user_id"] = $row["id"];
            $_SESSION["name"] = $row["full_name"];
            $_SESSION["role"] = $row["role"];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Wrong password";
        }

    } else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login | MindCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
    <div class="card">
        <h1>Student Login</h1>
        <p class="subtitle">Please login to continue 💙</p>

        <?php if ($error != "") { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>

        <form action="login.php" method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button class="btn primary" type="submit">Login</button>
        </form>

        <p class="back-link">
            ← <a href="index.php">Back to Home</a>
        </p>
    </div>
</div>

</body>
</html>
