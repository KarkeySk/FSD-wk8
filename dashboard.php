<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
}

$theme = "light";
if (isset($_COOKIE['theme'])) {
    $theme = $_COOKIE['theme'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?= $theme ?>">
<div class="container">
    <h2>Welcome to Dashboard</h2>

    <a href="preference.php">Change Theme</a><br><br>

    <form method="post" action="logout.php">
        <button class="logout-btn">Logout</button>
    </form>
</div>
</body>
</html>
