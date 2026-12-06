<?php

require_once "connection.php";
session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: index.php");
    exit();

}

$id = $_GET["id"];
$query = "SELECT * FROM items WHERE item_id = ?";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Items</title>
</head>
<body>
<h1>Item Place</h1>
<a href="home.php">Back to Marketplace</a>
<br><br>

<?php

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);
    echo "<h2>" . htmlspecialchars($row["item_name"]) . "</h2>";
    echo "Game: " . htmlspecialchars($row["game_name"]) . "<br>";
    echo "Description: " . htmlspecialchars($row["description"]) . "<br>";
    echo "Price: $" . htmlspecialchars($row["price"]) . "<br><br>";
    echo "<a href='inquiry.php?id=" . $row["item_id"] . "'>Send an Inquiry</a>";

} else {
    echo "Item not found.";
}

?>

<br><br>

<a href="logout.php">Logout</a>
</body>
</html>
