<?php
session_start();
require 'config.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: login-form.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // รับข้อมูลจากฟอร์ม
    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $firstname = $_POST['firstname'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $profile_image = $_POST['profile_image'];

    $sql = "UPDATE users SET username = ?, firstname = ?, surname = ?, email = ?, phone = ?, role = ?, profile_image = ? WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssssi", $username, $firstname, $surname, $email, $phone, $role, $profile_image, $user_id);
        
        if ($stmt->execute()) {
            header("Location: user-list.php");
            exit;
        } else {
            echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล";
        }

        $stmt->close();
    } else {
        echo "เกิดข้อผิดพลาดในการเตรียมคำสั่ง SQL";
    }
}

$conn->close();
?>
