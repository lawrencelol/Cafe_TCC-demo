<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="ISO-8859-1">
	<title>Welcome to the Caf&eacute;!</title>
	<link rel="stylesheet" href="css/styles.css">
</head>
<body class="bodyStyle">

	<div id="header" class="mainHeader">
		<hr>
		<div class="center">Caf&eacute;</div>
	</div>
    
    <div style="text-align: center; margin-top: 10px;">
        <a href="admin.php" style="font-size: 20px; color: blue;">[ADMIN: Manage Inventory]</a>
    </div>
	<br>

	<div id="mainContent">
		<hr>
		<div id="mainPictures" class="center">
            <table>
				<tr>
                    <?php
                    $sql = "SELECT * FROM items";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<td bgcolor="aquamarine" style="padding: 20px; border: 1px solid #ddd;">';
                            echo '<div class="cursiveText"><strong>' . $row["name"] . '</strong></div>';
                            echo '<img src="' . $row["image_url"] . '" height="150" width="auto"><br>';
                            echo '<div>' . $row["description"] . '</div>';
                            echo '<div style="font-size: 18px; color: darkred;">$' . $row["price"] . '</div>';
                            echo '</td>';
                        }
                    } else {
                        echo "<td>No items available right now.</td>";
                    }
                    ?>
				</tr>
			</table>
			<hr>
		</div>
	</div>

	<div id="aboutUs" class="center">
		<hr>
		<div><h2>About Us</h2></div>
			<table>
				<tr>
					<td><img src="images/Cafe-Owners.png" height=auto width="400"></td>
					<td><p>Frank and Martha have been adding sweetness to their customers's lives since 2016.</p></td>
				</tr>
			</table>
			<hr>
	</div>
    
    </body>
</html>