<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="light">
<div class="container">
    <h2>Register</h2>

    <form method="post">
        <input type="text" name="student_id" placeholder="Student ID" required>
        <input type="text" name="name" placeholder="Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>

    <?php
    if (isset($_POST['register'])) {
        $student_id = $_POST['student_id'];
        $name = $_POST['name'];
        $password = $_POST['password'];

        // Hash the password securely
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // Use updated column names: full_name and password_hash
        $stmt = $conn->prepare(
            "INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $student_id, $name, $hash);
        $stmt->execute();

        header("Location: login.php");
        exit();
    }
    ?>
</div>
</body>
</html>
