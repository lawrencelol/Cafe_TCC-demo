<?php
include 'db_connect.php';

// HANDLE ADD ITEM
if (isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $img = "images/Cookies.png"; // Default image for simplicity
    
    $sql = "INSERT INTO items (name, description, price, image_url) VALUES ('$name', '$desc', '$price', '$img')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('New item created successfully');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// HANDLE DELETE ITEM
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM items WHERE id=$id");
    header("Location: admin.php"); // Refresh page
}
?>

<!DOCTYPE html>
<html>
<head><title>Admin Panel</title></head>
<body>
    <h1>Caf&eacute; Admin Panel</h1>
    <a href="index.php">Back to Home Website</a>
    <hr>

    <h3>Add New Item</h3>
    <form method="post" action="admin.php">
        <input type="text" name="name" placeholder="Item Name" required><br><br>
        <input type="text" name="description" placeholder="Description" required><br><br>
        <input type="number" step="0.01" name="price" placeholder="Price" required><br><br>
        <button type="submit" name="add_item">Add Item</button>
    </form>

    <hr>

    <h3>Current Inventory</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM items");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>$" . $row['price'] . "</td>";
            echo "<td>";
            // Edit Link
            echo "<a href='edit.php?id=" . $row['id'] . "'>Edit</a> | ";
            // Delete Link
            echo "<a href='admin.php?delete=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>