<?php

require_once "connection.php";
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();

}
$item_id = $_GET["id"];
$query = "SELECT * FROM items WHERE item_id = ?";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $item_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

} else {

    echo "Item not found.";
    exit();

}

if (isset($_POST["submit"])) {
    $user_id = $_SESSION["user_id"];
    $message = trim($_POST["message"]);
    if ($message != "") {
        $query = "INSERT INTO inquiries (item_id, user_id, message)
                  VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "iis", $item_id, $user_id, $message);
        if (mysqli_stmt_execute($stmt)) {
            echo "Inquiry submitted successfully.";
        } else {
            echo "Error submitting inquiry.";
        }
    } else {
        echo "Please enter a message.";

    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Inquiry</title>
</head>
<body>
<h1>Item Place</h1>
<h2>Send an Inquiry</h2>

<?php
echo "Item: " . htmlspecialchars($row["item_name"]);
?>

<br><br>

<form method="POST" action="inquiry.php?id=<?php echo $item_id; ?>">
    Your Message:
    <br><br>
    <textarea name="message" rows="5" cols="40" required></textarea>
    <br><br>
    <input type="submit" name="submit" value="Send Inquiry">

</form>

<br>

<a href="home.php">Back to Marketplace</a>
<br><br>
<a href="myinquiries.php">My Inquiries</a>

</body>
</html>