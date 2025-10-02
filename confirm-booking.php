<?php
session_start();
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login-form.html");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ยืนยันการจอง</title>
    <link rel="stylesheet" href="static/css/dashboard-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <div class="logo">Sunee Market</div>
            <div class="justify-content-between" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="stall-list.php">จอง</a></li>
                    <li class="nav-item"><a class="nav-link active" href="confirm-booking.php">หลักฐานการจอง</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking-list.php">รายการจอง</a></li>
                    <li class="nav-item"><a class="nav-link" href="market-list.php">รายการแผงตลาด</a></li>
                    <li class="nav-item"><a class="nav-link" href="user-list.php">ผู้ใช้งาน</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <?php echo strtoupper($username); ?>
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

    <div class="container mt-4">
        <h3 class="mb-4">หลักฐานการจอง</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>ผู้จอง</th>
                        <th>ชื่อแผง</th>
                        <th>ราคาจอง</th>
                        <th>สลิป</th>
                        <th>สถานะ</th>
                        <?php if ($role === 'admin') echo '<th>การอนุมัติ</th>'; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT b.id, b.username, m.market_name, m.market_price, b.payment_slip, b.status, m.id AS stall_id
                            FROM booking b
                            JOIN marketlist m ON b.stall_id = m.id
                            ORDER BY b.id DESC";
                    $result = $conn->query($sql);
                    $index = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $index++ ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['market_name']) ?></td>
                        <td><?= htmlspecialchars($row['market_price']) ?> บาท</td>
                        <td>
                            <button class="btn btn-info btn-sm" onclick="viewSlip('uploads/<?= htmlspecialchars($row['payment_slip']) ?>')">ดูสลิป</button>
                        </td>
                        <td>
                            <?php if ($row['status'] === 'รออนุมัติ'): ?>
                                <span class="badge bg-warning text-dark">รออนุมัติ</span>
                            <?php else: ?>
                                <span class="badge bg-success">อนุมัติแล้ว</span>
                            <?php endif; ?>
                        </td>
                        <?php if ($role === 'admin'): ?>
                        <td>
                            <?php if ($row['status'] === 'รออนุมัติ'): ?>
                                <form method="POST" action="approve-booking.php" style="display:inline;">
                                    <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="stall_id" value="<?= $row['stall_id'] ?>">
                                    <button type="submit" class="btn btn-success btn-sm">อนุมัติ</button>
                                </form>
                                <form method="POST" action="reject-booking.php" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="stall_id" value="<?= $row['stall_id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">ไม่อนุมัติ</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>✔ อนุมัติแล้ว</button>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function viewSlip(file) {
            Swal.fire({
                title: 'ดูสลิป',
                imageUrl: file,
                imageWidth: 400,
                imageHeight: 300,
                imageAlt: 'Payment Slip',
                showCloseButton: true
            });
        }
    </script>
</body>
</html>
