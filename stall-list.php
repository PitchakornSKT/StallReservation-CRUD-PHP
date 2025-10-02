<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login-form.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จองแผงตลาด</title>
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
                    <li class="nav-item"><a class="nav-link active" href="stall-list.php">จอง</a></li>
                    <li class="nav-item"><a class="nav-link" href="confirm-booking.php">หลักฐานการจอง</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking-list.php">รายการจอง</a></li>
                    <li class="nav-item"><a class="nav-link" href="market-list.php">รายการแผงตลาด</a></li>
                    <li class="nav-item"><a class="nav-link" href="user-list.php">ผู้ใช้งาน</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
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

    <div class="container mt-4">
        <h3 class="mb-4">จองแผงตลาด</h3>
        <div class="row">
            <?php
            $sql = "SELECT * FROM marketlist";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['market_name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($row['market_detail']) ?></p>
                        <p class="card-text">ราคา: <strong><?= htmlspecialchars($row['market_price']) ?> บาท</strong></p>
                        <p class="card-text">
                            สถานะ:
                            <?php if ($row['status'] === 'ว่าง'): ?>
                                <span class="text-success"><?= $row['status'] ?></span>
                            <?php else: ?>
                                <span class="text-danger"><?= $row['status'] ?></span>
                            <?php endif; ?>
                        </p>
                        <?php if ($row['status'] === 'ว่าง'): ?>
                            <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#paymentModal<?= $row['id'] ?>">จอง</button>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled>ไม่สามารถจองได้</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="paymentModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="paymentLabel<?= $row['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-center">
                        <div class="modal-header">
                            <h5 class="modal-title" id="paymentLabel<?= $row['id'] ?>">ชำระเงินเพื่อจองแผง</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>กรุณาสแกน QR Code เพื่อชำระเงิน</p>
                            <img src="static/images/qrcode/Rickrolling_QR_code.png" alt="QR Code" style="width: 200px;" class="img-fluid mb-2">
                            <p><strong>ราคา <?= htmlspecialchars($row['market_price']) ?> บาท</strong></p>
                            <form id="form-<?= $row['id'] ?>" method="POST" action="book-stall.php">
                                <input type="hidden" name="stall_id" value="<?= $row['id'] ?>">
                                <div class="mb-3">
                                    <label for="slip-<?= $row['id'] ?>" class="form-label">อัปโหลดสลิปการชำระเงิน</label>
                                    <input type="file" name="payment_slip" class="form-control" id="slip-<?= $row['id'] ?>" required>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                            <button type="button" class="btn btn-success" onclick="showPaymentPopup(<?= $row['id'] ?>)">ชำระเงินแล้ว</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function showPaymentPopup(stallId) {
        var modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal' + stallId));
        modal.hide();
        Swal.fire({
            icon: 'success',
            title: '✅ การจองสำเร็จ',
            text: 'ระบบได้บันทึกการจองของคุณแล้ว',
            confirmButtonText: 'ตกลง',
            customClass: {
                confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
        }).then(() => {
            document.getElementById(`form-${stallId}`).submit();
        });
    }
    </script>
</body>
</html>
