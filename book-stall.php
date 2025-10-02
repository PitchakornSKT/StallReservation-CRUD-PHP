<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login-form.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['stall_id'])) {
    $user_id = $_SESSION['id'];
    $stall_id = intval($_POST['stall_id']);
    $booking_date = date("Y-m-d H:i:s");

    $check = $conn->query("SELECT status FROM marketlist WHERE id = $stall_id");
    $stall = $check->fetch_assoc();

    if ($stall && $stall['status'] === 'ว่าง') {
        $insert = $conn->prepare("INSERT INTO booking (user_id, stall_id, username, booking_date) VALUES (?, ?, ?, ?)");
        $insert->bind_param("iiss", $user_id, $stall_id, $_SESSION['username'], $booking_date);
        $insert->execute();

        $conn->query("UPDATE marketlist SET status = 'ไม่ว่าง' WHERE id = $stall_id");

        header("Location: booking-list.php?success=1");
        exit;
    } else {
        header("Location: stall-list.php?error=already_booked");
        exit;
    }
} else {
    header("Location: stall-list.php");
    exit;
}
