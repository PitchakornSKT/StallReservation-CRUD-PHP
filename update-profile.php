<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login-form.html");
    exit;
}

$username = $_SESSION['username'];
$firstname = $_POST['fisrtname'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';

$profile_image = $_FILES['profile_image'];
$image_name = null;

if ($profile_image['name']) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!in_array($profile_image['type'], $allowed_types)) {
        die("ประเภทไฟล์ไม่ถูกต้อง อนุญาตเฉพาะ JPG, PNG เท่านั้น");
    }

    $image_name = time() . "_" . basename($profile_image["name"]);
    $target_dir = "static/images/users/";
    $target_file = $target_dir . $image_name;

    if (!move_uploaded_file($profile_image["tmp_name"], $target_file)) {
        die("อัปโหลดรูปภาพไม่สำเร็จ");
    }
}

if ($image_name) {
    $sql = "UPDATE users SET firstname=?, email=?, phone=?, profile_image=? WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $firstname, $email, $phone, $image_name, $username);
} else {
    $sql = "UPDATE users SET firstname=?, email=?, phone=? WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $firstname, $email, $phone, $username);
}

if ($stmt->execute()) {
    header("Location: user-profile.php?updated=1");
    exit;
} else {
    echo "เกิดข้อผิดพลาดในการอัปเดต: " . $stmt->error;
}
?>
