<?php
$theme = "light";

if (isset($_COOKIE['theme'])) {
    $theme = $_COOKIE['theme'];
}

if (isset($_POST['theme'])) {
    setcookie("theme", $_POST['theme'], time() + 86400 * 30);
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Preference</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?= $theme ?>">
<div class="container">
    <h2>Select Theme</h2>

    <form method="post">
        <select name="theme">
            <option value="light">Light Mode</option>
            <option value="dark">Dark Mode</option>
        </select>
        <button>Save</button>
    </form>
</div>
</body>
</html>
