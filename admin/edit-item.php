<?php
include "../db.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM food_items WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <div class="sidebar">
        <h2>Admin</h2>
        <a href="inventory.php">⬅ Back to Inventory</a>
    </div>

    <div class="main">
        <div class="card">
            <h2>Edit Food Item</h2>

            <form method="post">
                <input type="text" name="food_name" value="<?= $row['food_name'] ?>" required>

                <select name="food_type" required>
                    <option <?= $row['food_type']=="Vegetables"?"selected":"" ?>>Vegetables</option>
                    <option <?= $row['food_type']=="Fruits"?"selected":"" ?>>Fruits</option>
                    <option <?= $row['food_type']=="Dairy"?"selected":"" ?>>Dairy</option>
                    <option <?= $row['food_type']=="Meat"?"selected":"" ?>>Meat</option>
                    <option <?= $row['food_type']=="Others"?"selected":"" ?>>Others</option>
                </select>

                <select name="storage" required>
                    <option <?= $row['storage']=="Room"?"selected":"" ?>>Room</option>
                    <option <?= $row['storage']=="Refrigerator"?"selected":"" ?>>Fridge</option>
                    <option <?= $row['storage']=="Freezer"?"selected":"" ?>>Freezer</option>
                </select>

                <input type="number" name="quantity" value="<?= $row['quantity'] ?>" required>

                <button type="submit" name="update">Update Item</button>
            </form>

            <?php
            if (isset($_POST['update'])) {
                $food = $_POST['food_name'];
                $type = $_POST['food_type'];
                $storage = $_POST['storage'];
                $qty = $_POST['quantity'];

                $conn->query("
                    UPDATE food_items 
                    SET food_name='$food',
                        food_type='$type',
                        storage='$storage',
                        quantity='$qty'
                    WHERE id=$id
                ");

                header("Location: inventory.php");
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
