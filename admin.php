<?php

require_once "connection.php";
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

if ($_SESSION["role"] != "admin") {
    echo "Access denied. Administrators only.";
    exit();
}
if (isset($_POST["send_reply"])) {

    $inquiry_id = $_POST["inquiry_id"];
    $reply = trim($_POST["reply"]);

    if ($reply != "") {
        
        $query = "UPDATE inquiries SET reply = ? WHERE inquiry_id = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "si", $reply, $inquiry_id);
        mysqli_stmt_execute($stmt); 
    }
}
if (isset($_POST["add"])) {
    $item_name = $_POST["item_name"];
    $game_name = $_POST["game_name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $query = "INSERT INTO items (item_name, game_name, description, price)
              VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "sssd", $item_name, $game_name, $description, $price);
    mysqli_stmt_execute($stmt);
}

if (isset($_POST["delete"])) {
    $item_id = $_POST["item_id"];
    $query = "DELETE FROM items WHERE item_id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "i", $item_id);
    mysqli_stmt_execute($stmt);
}

$query = "SELECT * FROM items";
$result = mysqli_query($con, $query);
$inquiry_sql = "SELECT inquiries.inquiry_id, inquiries.message, inquiries.reply, users.name, items.item_name
FROM inquiries
INNER JOIN users ON inquiries.user_id = users.user_id
INNER JOIN items ON inquiries.item_id = items.item_id";
$inquiries_result = mysqli_query($con, $inquiry_sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
<h1>Admin Dashboard</h1>
<h2>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?></h2>
<a href="home.php">Marketplace</a>
<br><br>
<a href="logout.php">Logout</a>
<hr>
<h2>Add a New Item</h2>

<form method="POST" action="admin.php">
    Item Name:
    <input type="text" name="item_name" required>
    <br><br>
    Game Name:
    <input type="text" name="game_name" required>
    <br><br>
    Description:
    <input type="text" name="description" required>
    <br><br>
    Price:
    <input type="number" name="price" step="0.01" min="0" required>
    <br><br>
    <input type="submit" name="add" value="Add Item">

</form>

<hr>

<h2>Manage Marketplace Items</h2>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<h3>" . htmlspecialchars($row["item_name"]) . "</h3>";
        echo "Game: " . htmlspecialchars($row["game_name"]) . "<br>";
        echo "Price: $" . htmlspecialchars($row["price"]) . "<br><br>";
        ?>

        <form method="POST" action="admin.php">
            <input type="hidden" name="item_id"
                   value="<?php echo $row["item_id"]; ?>">
            <input type="submit" name="delete" value="Delete Item">
        </form>
        <hr>

        <?php
    }

} else {

    echo "No items are currently available.";

}

?>

<h2>Customer Messages</h2>
<?php
while ($inquiry = mysqli_fetch_assoc($inquiries_result)) {
    echo "<h3>" . htmlspecialchars($inquiry["item_name"]) . "</h3>";
    echo "Name: " . htmlspecialchars($inquiry["name"]) . "<br>";
    echo "Message: " . htmlspecialchars($inquiry["message"]) . "<br>";
    echo "reply: " . htmlspecialchars($inquiry["reply"] ?? "") . "<br><br>";
    ?>
    <form method="POST" action="admin.php">
        <input type="hidden" name="inquiry_id"
            value="<?php echo $inquiry["inquiry_id"]; ?>"> 
        <textarea name="reply" placeholder="write your reply" required></textarea>
        <br><br>
        <input type="submit" name="send_reply" value="Send Reply">

    </form>
    <?php
}
?>
<hr>
</body>
</html>
