<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $firstname = trim($_POST["firstname"]);
    $surname = trim($_POST["surname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);


    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('บัญชีนี้มีอยู่แล้ว'); window.location.href = 'register-form.html';</script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password, firstname, surname, email, phone) VALUES (?, ?, ?, ? ,? ,?)");
        $stmt->bind_param("ssssss", $username, $hashed_password, $firstname, $surname, $email, $phone);

        if ($stmt->execute()) {
            echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location.href = 'login-form.html';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาดในการสมัคร'); window.location.href = 'register-form.html';</script>";
        }

        $stmt->close();
    }

    $check->close();
}
?>
