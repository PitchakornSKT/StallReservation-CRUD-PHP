<?php
require 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM marketlist WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: market-list.php");
exit;
?>
