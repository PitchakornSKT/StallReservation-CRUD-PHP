<?php
session_start();
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login-form.html");
    exit;
}

if (isset($_POST['id']) && isset($_POST['stall_id'])) {
    $id = $_POST['id'];  // ใช้ id ที่ส่งมาจากฟอร์ม
    $stall_id = $_POST['stall_id']; // ใช้ stall_id

    $sql = "DELETE FROM booking WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $sql_update = "UPDATE marketlist SET status = 'ว่าง' WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("i", $stall_id);
        $stmt_update->execute();

        if ($stmt_update->affected_rows > 0) {
            header("Location: confirm-booking.php");
            exit;
        } else {
            echo "ไม่สามารถอัปเดตสถานะแผง";
        }
    } else {
        echo "เกิดข้อผิดพลาดในการยกเลิกการจอง";
    }
} else {
    echo "ข้อมูลไม่ครบถ้วน";
}
?>
