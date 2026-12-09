<?php

require_once "connection.php";
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();

}

$user_id = $_SESSION["user_id"];

$query = "SELECT inquiries.message, inquiries.reply,
          items.item_name, items.game_name
          FROM inquiries
          INNER JOIN items
          ON inquiries.item_id = items.item_id
          WHERE inquiries.user_id = ?";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html>

<head>
    <title>My Inquiries - Item Place</title>
</head>
<body>
<h1>Item Place</h1>
<h2>My Inquiries</h2>
<a href="home.php">Back to Marketplace</a>
<br><br>
<a href="logout.php">Logout</a>
<hr>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<h3>" . htmlspecialchars($row["item_name"]) . "</h3>";
        echo "Game: " . htmlspecialchars($row["game_name"]) . "<br><br>";
        echo "<b>Your Inquiry:</b><br>";
        echo htmlspecialchars($row["message"]) . "<br><br>";
        echo "<b>Administrator Reply:</b><br>";
        if (!empty($row["reply"])) {
            echo htmlspecialchars($row["reply"]);
        } else {
            echo "Waiting for a reply.";
        }
        echo "<hr>";
    }

} else {
    echo "You have not submitted any inquiries yet.";

}

?>

</body>
</html>
