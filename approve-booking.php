<?php
session_start();
require 'config.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: login-form.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id']) && isset($_POST['stall_id'])) {
    $booking_id = $_POST['booking_id'];
    $stall_id = $_POST['stall_id'];  // รับค่าของ stall_id
    $status = 'อนุมัติ';  // สถานะที่ต้องการอัปเดต

    // เริ่มการอัปเดตสถานะการจอง
    $sql = "UPDATE booking SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si', $status, $booking_id);

    if ($stmt->execute()) {
        // การอัปเดตสถานะการจองสำเร็จ

        // เปลี่ยนสถานะแผงให้เป็น "จองแล้ว"
        $sql_update = "UPDATE marketlist SET status = 'จองแล้ว' WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param('i', $stall_id);

        if ($stmt_update->execute()) {
            header("Location: confirm-booking.php");
            exit;
        } else {
            echo "ไม่สามารถอัปเดตสถานะแผงตลาดได้: " . $stmt_update->error;
        }
    } else {
        echo "เกิดข้อผิดพลาดในการอัปเดตสถานะการจอง: " . $stmt->error;
    }
}
?>
