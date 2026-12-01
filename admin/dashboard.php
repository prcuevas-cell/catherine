
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="login-container">
    <h1>Welcome, Admin!</h1>

    <p>You have successfully logged in to your portfolio dashboard.</p>

    <h3>Manage Your Portfolio</h3>

    <p>Choose what you want to manage:</p>

    <a href="manage_personal.php">Personal Information</a><br><br>
    <a href="manage_skills.php">Skills</a><br><br>
    <a href="manage_projects.php">Projects</a><br><br>
    <a href="manage_experience.php">Experience</a><br><br>

    <a href="logout.php">Log Out</a>
</div>

</body>
</html>
