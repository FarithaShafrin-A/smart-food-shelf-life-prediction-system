<?php
include "../db.php";
include "sidebar.php";

$keyword = $_GET['keyword'] ?? '';
$type = $_GET['type'] ?? '';
$storage = $_GET['storage'] ?? '';

$sql = "SELECT *, DATEDIFF(expiry_date, CURDATE()) AS days_left FROM food_items WHERE 1";

if ($keyword != '') {
    $sql .= " AND food_name LIKE '%$keyword%'";
}
if ($type != '') {
    $sql .= " AND food_type = '$type'";
}
if ($storage != '') {
    $sql .= " AND storage = '$storage'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search & Filter</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
<!-- MAIN -->
    <div class="main">
        <h2>Search & Filter Food Items</h2>

        <!-- SEARCH FORM -->
        <form method="get" style="margin-bottom:20px;">
            <input type="text" name="keyword" placeholder="Search by food name" value="<?= $keyword ?>">

            <select name="type">
                <option value="">All Types</option>
                <option value="Veg">Veg</option>
                <option value="Non-Veg">Non-Veg</option>
                <option value="Dairy">Dairy</option>
            </select>

            <select name="storage">
                <option value="">All Storage</option>
                <option value="Room">Room</option>
                <option value="Fridge">Fridge</option>
                <option value="Freezer">Freezer</option>
            </select>

            <button type="submit">Search</button>
        </form>

        <!-- RESULT TABLE -->
        <table>
            <tr>
                <th>Food</th>
                <th>Type</th>
                <th>Storage</th>
                <th>Qty</th>
                <th>Status</th>
                <th>Expiry</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) {

                if ($row['days_left'] < 0) {
                    $status = "<span class='expired'>Expired</span>";
                } elseif ($row['days_left'] <= 3) {
                    $status = "<span class='near'>Near Expiry</span>";
                } else {
                    $status = "<span class='safe'>Safe</span>";
                }
            ?>

            <tr>
                <td><?= $row['food_name'] ?></td>
                <td><?= $row['food_type'] ?></td>
                <td><?= $row['storage'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $status ?></td>
                <td><?= $row['expiry_date'] ?></td>
            </tr>

            <?php } ?>
        </table>

    </div>
</div>
<script src="../assets/sidebar.js"></script>
</body>
</html>
