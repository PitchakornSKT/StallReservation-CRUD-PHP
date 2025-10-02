<?php
require 'config.php';

$id = $_POST['id'];
$market_name = $_POST['market_name'];
$market_detail = $_POST['market_detail'];
$market_price = $_POST['market_price'];
$status = $_POST['status'];

$sql = "UPDATE marketlist SET market_name=?, market_detail=?, market_price=?, status=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $market_name, $market_detail, $market_price, $status, $id);
$stmt->execute();

header("Location: market-list.php");
exit;
?>
