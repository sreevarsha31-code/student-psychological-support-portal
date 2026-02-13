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
    <title>Mental Health Resources</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="resource-card">
    <h1>Mental Health Resources</h1>
    <p class="subtitle">Your well-being matters. You are not alone 💙</p>

    <div class="section">
        <h3>📞 Helpline Numbers</h3>
        <p>AASRA – <strong>91-22-27546669</strong></p>
        <p>Kiran (Govt of India) – <strong>1800-599-0019</strong></p>
        <p>Snehi – <strong>91-22-2772-6771</strong></p>
    </div>

    <div class="section">
        <h3>🧘 Self-Care Tips</h3>
        <p>Practice deep breathing for 5 minutes</p>
        <p>Get enough sleep</p>
        <p>Talk to someone you trust</p>
        <p>Take short breaks from screens</p>
    </div>

    <div class="section">
        <h3>📘 Helpful Articles</h3>
        <p>Understanding Stress & Anxiety</p>
        <p>How to Manage Exam Pressure</p>
        <p>Building Healthy Habits</p>
    </div>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>


        <a href="dashboard.php" class="btn back-btn">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
