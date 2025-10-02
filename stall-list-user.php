<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: login-form.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จองแผงตลาด - Sunee Market</title>
    <link rel="stylesheet" href="static/css/dashboard-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-color: #003b95;
            --secondary-color: #f5b205;
            --success-color: #28a745;
            --danger-color: #dc3545;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .container {
            max-width: 1200px;
            padding-top: 2rem;
            padding-bottom: 3rem;
        }
        
        h3 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 2rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--secondary-color);
            display: inline-block;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }
        
        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .card-title {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }
        
        .card-text {
            color: #555;
            margin-bottom: 0.5rem;
            flex-grow: 1;
        }
        
        .btn-success {
            background-color: var(--success-color);
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            border-radius: 8px;
            padding: 0.5rem 1rem;
        }
        
        .text-success {
            color: var(--success-color) !important;
            font-weight: 600;
        }
        
        .text-danger {
            color: var(--danger-color) !important;
            font-weight: 600;
        }
        
        .modal-content {
            border-radius: 12px;
            border: none;
        }
        
        .modal-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 12px 12px 0 0;
        }
        
        .modal-title {
            font-weight: 600;
        }
        
        .btn-close {
            filter: invert(1);
        }
        
        .qr-code-img {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 10px;
            background: white;
            margin: 0 auto 1rem;
        }
        
        .price-highlight {
            font-size: 1.2rem;
            color: var(--primary-color);
            font-weight: 600;
            margin: 1rem 0;
        }
        
        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            margin: 1rem 0;
            transition: all 0.3s ease;
        }
        
        .upload-area:hover {
            border-color: var(--primary-color);
            background-color: rgba(0, 59, 149, 0.05);
        }
        
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
        }
        
        .nav-link.active {
            color: var(--secondary-color) !important;
            font-weight: 600;
        }
        
        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: none;
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background-color: rgba(0, 59, 149, 0.1);
        }
        
        .username-display {
            font-weight: 600;
            color: white;
        }
        
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <div class="logo">Sunee Market</div>
            <div class="justify-content-between" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="stall-list-user.php"><i class="fas fa-store me-1"></i> จองแผง</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking-list-user.php"><i class="fas fa-list me-1"></i> รายการจอง</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> <span class="username-display"><?php echo strtoupper($_SESSION['username']); ?></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="user-profile-user.php"><i class="fas fa-user-cog me-2"></i> ตั้งค่าบัญชี</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> ออกจากระบบ</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h3 class="mb-4"><i class="fas fa-store me-2"></i>เลือกแผงที่ต้องการจอง</h3>
        <div class="row">
            <?php
            $sql = "SELECT * FROM marketlist";
            $result = $conn->query($sql);

            while ($row = $result->fetch_assoc()):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-store-alt me-2"></i><?= htmlspecialchars($row['market_name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($row['market_detail']) ?></p>
                        <p class="card-text"><i class="fas fa-tag me-2"></i>ราคา: <strong><?= htmlspecialchars($row['market_price']) ?> บาท</strong></p>
                        <p class="card-text">
                            <i class="fas fa-info-circle me-2"></i>สถานะ:
                            <?php if ($row['status'] === 'ว่าง'): ?>
                                <span class="text-success"><i class="fas fa-check-circle me-1"></i>ว่าง</span>
                            <?php else: ?>
                                <span class="text-danger"><i class="fas fa-times-circle me-1"></i>ไม่ว่าง</span>
                            <?php endif; ?>
                        </p>
                        <?php if ($row['status'] === 'ว่าง'): ?>
                            <button class="btn btn-success w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#paymentModal<?= $row['id'] ?>">
                                <i class="fas fa-calendar-check me-2"></i>จองแผง
                            </button>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100 mt-auto" disabled>
                                <i class="fas fa-ban me-2"></i>ไม่สามารถจองได้
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="paymentModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="paymentLabel<?= $row['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-center">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-qrcode me-2"></i>สแกน QR เพื่อจองแผง</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>กรุณาสแกนเพื่อชำระเงิน</p>
                            <img src="static/images/qrcode/Rickrolling_QR_code.png" alt="QR Code" class="img-fluid qr-code-img mb-3" style="max-width: 200px;">
                            <p class="price-highlight">ราคา <?= htmlspecialchars($row['market_price']) ?> บาท</p>
                            <form id="form-<?= $row['id'] ?>" method="POST" action="book-stall.php" enctype="multipart/form-data">
                                <input type="hidden" name="stall_id" value="<?= $row['id'] ?>">
                                <div class="upload-area">
                                    <i class="fas fa-cloud-upload-alt fa-3x mb-3" style="color: var(--primary-color);"></i>
                                    <p class="mb-3">ลากไฟล์สลิปมาวางที่นี่หรือคลิกเพื่อเลือกไฟล์</p>
                                    <input type="file" name="payment_slip" class="form-control" required>
                                </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i>ยกเลิก</button>
                            <button type="button" class="btn btn-success" onclick="submitPayment(<?= $row['id'] ?>)">
                                <i class="fas fa-check-circle me-2"></i>ยืนยันการจอง
                            </button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function submitPayment(stallId) {
        const form = document.getElementById('form-' + stallId);
        const fileInput = form.querySelector('input[type="file"]');
        
        if (!fileInput.files.length) {
            Swal.fire({
                icon: 'error',
                title: 'กรุณาอัปโหลดสลิป',
                text: 'คุณต้องอัปโหลดสลิปการชำระเงินก่อน',
                confirmButtonText: 'ตกลง',
                customClass: {
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
            return;
        }
        
        const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal' + stallId));
        modal.hide();
        
        Swal.fire({
            icon: 'success',
            title: 'จองสำเร็จ',
            text: 'ระบบได้บันทึกการจองของคุณแล้ว',
            confirmButtonText: 'ตกลง',
            customClass: {
                confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
        }).then(() => {
            form.submit();
        });
    }
    </script>
</body>
</html>