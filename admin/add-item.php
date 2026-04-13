<?php 
include "../db.php";
include "sidebar.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food Item</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
<div class="container">

    <!-- MAIN CONTENT ONLY -->
    <div class="main">
        <div class="card">
            <h2>Add New Food Item</h2>

            <form method="post">
                <input type="text" name="food_name" placeholder="Food Name" required>

                <select name="type" required>
                    <option value="">Select Food Type</option>
                    <option>Vegetables</option>
                    <option>Fruits</option>
                    <option>Dairy</option>
                    <option>Meat</option>
                    <option>Others</option>
                </select>

                <select name="storage" required>
                    <option value="">Select Storage</option>
                    <option>Room</option>
                    <option>Fridge</option>
                    <option>Freezer</option>
                </select>

                <input type="number" name="quantity" placeholder="Quantity" required>
                <input type="number" name="shelf_life" placeholder="Base Shelf Life (days)" required>

                <button type="submit" name="add">Add Item</button>
            </form>

            <?php
            if (isset($_POST['add'])) {
                $food = $_POST['food_name'];
                $type = $_POST['type'];
                $storage = $_POST['storage'];
                $qty = $_POST['quantity'];
                $life = $_POST['shelf_life'];

                $expiry = date('Y-m-d', strtotime("+$life days"));

                $conn->query("
                    INSERT INTO food_items 
                    (food_name, food_type, storage, quantity, expiry_date)
                    VALUES ('$food','$type','$storage','$qty','$expiry')
                ");

                echo "<p style='color:green;margin-top:15px;'>Item Added Successfully!</p>";
            }
            ?>
        </div>
    </div>

</div>
<script src="../assets/sidebar.js"></script>
</body>
</html>
