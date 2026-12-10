<?php 
if (isset($_GET['error'])) {
    echo "Invalid Creds";
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>
<body>
<h1>Item Place</h1>
<h2>Login</h2>

<form action="login.php" method="POST">
    Email:
    <input type="text" name="email" required>
    <br><br>
    Password:
    <input type="password" name="password" required>
    <br><br>
    <input type="submit" value="Login">

</form>
<br>
<p>Don't have an account?</p>
<a href="register.php">Register Here</a>

</body>
</html>
