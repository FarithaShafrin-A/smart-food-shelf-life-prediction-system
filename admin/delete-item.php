<?php
include "../db.php";

$id = $_GET['id'];

$conn->query("DELETE FROM food_items WHERE id=$id");

header("Location: inventory.php");
?>
