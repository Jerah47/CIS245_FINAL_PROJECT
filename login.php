<?php

require_once "connection.php";
session_start();

$email = $_POST["email"];
$password = $_POST["password"];

$query = "SELECT * FROM users WHERE email = ?";

$stmt = mysqli_prepare($con, $query);

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row["password"])) {

        $_SESSION["user_id"] = $row["user_id"];
        $_SESSION["name"] = $row["name"];
        $_SESSION["role"] = $row["role"];

        header("Location: home.php");

    } else {

        header("Location: index.php?error=invalid");
        exit();

    }

} else {

    header("Location: index.php?error=invalid");
        exit();

}

?>