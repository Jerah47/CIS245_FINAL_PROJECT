<?php

require_once "connection.php";

if (isset($_POST["register"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = "user";
    $query = "INSERT INTO users (name, email, password, role)
              VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hashed_password, $role);
    if (mysqli_stmt_execute($stmt)) {
        echo "Registration successful!";
    } else {
        echo "Error creating account.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Registration</title>
</head>
<body>
<h1>Item Place</h1>
<h2>Create an Account</h2>

<form method="POST" action="register.php">
    Name:
    <input type="text" name="name" required>
    <br><br>
    
    Email:
    <input type="email" name="email" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>
    
    <input type="submit" name="register" value="Register">

</form>
<br>
<a href="index.php">Back to Login</a>

</body>
</html>
