<?php
session_start();
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login-form.html");
    exit;
}

$sql = "SELECT b.id, b.username, b.booking_date, b.status AS booking_status, m.market_name
        FROM booking b
        JOIN marketlist m ON b.stall_id = m.id
        ORDER BY b.booking_date DESC";

$result = $conn->query($sql);

if (!$result) {
    die("เกิดข้อผิดพลาดในการดึงข้อมูล: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการจอง</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="static/css/dashboard-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg">
        <div class="container">
            <div class="logo">Sunee Market</div>
            <div class="justify-content-between" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item">
                <a class="nav-link" href="stall-list.php">จอง</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="confirm-booking.php">หลักฐานการจอง</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" href="booking-list.php">รายการจอง</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="market-list.php">รายการแผงตลาด</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="user-list.php">ผู้ใช้งาน</a>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php echo strtoupper($_SESSION['username']); ?>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="user-profile.php">ตั้งค่าบัญชี</a></li>
                    <li><a class="dropdown-item" href="logout.php">ออกจากระบบ</a></li>
                </ul>
                </li>
            </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">รายการจองทั้งหมด</h2>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>รหัส</th>
                    <th>แผง</th>
                    <th>ผู้จอง</th>
                    <th>วันที่จอง</th>
                    <th>สถานะ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['market_name']); ?></td>
                            <td><?= htmlspecialchars($row['username']); ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['booking_date'])); ?></td>
                            <td>
                                <?php
                                    $status = $row['booking_status'];
                                    $badge = match($status) {
                                        'รออนุมัติ' => 'warning',
                                        'อนุมัติ' => 'success',
                                        'ไม่อนุมัติ' => 'danger',
                                        default => 'secondary'
                                    };
                                ?>
                                <span class="badge bg-<?= $badge; ?>"><?= $status; ?></span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">ไม่มีรายการจอง</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
