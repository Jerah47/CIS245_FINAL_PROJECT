<?php

require_once "connection.php";
session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: index.php");

}

$query = "SELECT * FROM items";

$result = mysqli_query($con, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title></title>

</head>

<body>

<h1></h1>

<?php

echo "Welcome, " . $_SESSION["name"];

?>

<br><br>

<?php

if ($_SESSION["role"] == "admin") {

    echo '<a href="admin.php">Admin Dashboard</a>';
    echo "<br><br>";

}

?>

<a href="myinquiries.php">My Inquiries</a>

<br><br>

<a href="logout.php">Logout</a>

<h2>Marketplace</h2>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<h3>" . $row["item_name"] . "</h3>";

        echo "Game: " . $row["game_name"] . "<br>";
        echo "Price: $" . $row["price"] . "<br>";

        echo "<a href='item.php?id=" . $row["item_id"] . "'>View Item</a>";

        echo "<hr>";

    }

} else {

    echo "No items are currently available.";

}

?>

</body>

</html>