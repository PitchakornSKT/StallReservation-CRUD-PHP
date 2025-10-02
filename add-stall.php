<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: login-form.html");
    exit;
}
require 'config.php';

$market_name = $_POST['market_name'];
$market_detail = $_POST['market_detail'];
$market_price = $_POST['market_price'];
$status = $_POST['status'];

$sql = "INSERT INTO marketlist (market_name, market_detail, market_price, status) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $market_name, $market_detail ,$market_price, $status);

$stmt->execute();

header("Location: market-list.php");
exit;
