<?php
include "../db.php";

// File name
$filename = "food_inventory_" . date("Y-m-d") . ".csv";

// Headers to force download
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=\"$filename\"");

// Open output stream
$output = fopen("php://output", "w");

// CSV column headers
fputcsv($output, [
    "Food Name",
    "Type",
    "Storage",
    "Quantity",
    "Status",
    "Expiry Date"
]);

// Fetch data
$result = $conn->query("
    SELECT food_name, food_type, storage, quantity, expiry_date,
    DATEDIFF(expiry_date, CURDATE()) AS days_left
    FROM food_items
");

// Write rows
while ($row = $result->fetch_assoc()) {

    if ($row['days_left'] < 0) {
        $status = "Expired";
    } elseif ($row['days_left'] <= 3) {
        $status = "Near Expiry";
    } else {
        $status = "Safe";
    }

    fputcsv($output, [
        $row['food_name'],
        $row['food_type'],
        $row['storage'],
        $row['quantity'],
        $status,
        $row['expiry_date']
    ]);
}

// Close output
fclose($output);
exit;
