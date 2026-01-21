<?php
include 'db_connect.php';

$id = $_GET['id'];
$row = $conn->query("SELECT * FROM items WHERE id=$id")->fetch_assoc();

if (isset($_POST['update_item'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    $sql = "UPDATE items SET name='$name', description='$desc', price='$price' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Edit Item</h2>
    <form method="post">
        Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
        Description: <input type="text" name="description" value="<?php echo $row['description']; ?>"><br><br>
        Price: <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>"><br><br>
        <button type="submit" name="update_item">Update Item</button>
    </form>
    <br>
    <a href="admin.php">Cancel</a>
</body>
</html>