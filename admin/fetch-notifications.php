<?php
include "../db.php";

$data = [];

$result = mysqli_query($conn, "
    SELECT food_name, expiry_date 
    FROM food_items
    ORDER BY expiry_date ASC
");

$today = date("Y-m-d");

while ($row = mysqli_fetch_assoc($result)) {

    if ($row['expiry_date'] < $today) {
        $status = "Expired";
        $class  = "expired";
    } elseif ($row['expiry_date'] == $today) {
        $status = "Expiring Today";
        $class  = "today";
    } else {
        $status = "Near Expiry";
        $class  = "near";
    }

    $data[] = [
        "food_name"   => $row['food_name'],
        "expiry_date" => $row['expiry_date'],
        "status"      => $status,
        "class"       => $class
    ];
}

header("Content-Type: application/json");
echo json_encode(["notifications" => $data]);
