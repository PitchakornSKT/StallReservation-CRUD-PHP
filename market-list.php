<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: login-form.html");
    exit;
}
require 'config.php';

$sql = "SELECT * FROM marketlist";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการแผงตลาด - Sunee Market</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="static/css/dashboard-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .market-table {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
        }
        
        .status-available {
            color: var(--success-color);
            font-weight: 600;
        }
        
        .status-booked {
            color: var(--warning-color);
            font-weight: 600;
        }
        
        .status-unavailable {
            color: var(--danger-color);
            font-weight: 600;
        }
        
        .action-buttons .btn {
            margin: 0 2px;
            min-width: 70px;
        }
        
        .price-column {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }
        
        .modal-title {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <div class="logo">Sunee Market</div>
            <div class="justify-content-between" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="stall-list.php"><i class="fas fa-store me-2"></i>จองแผง</a></li>
                    <li class="nav-item"><a class="nav-link" href="confirm-booking.php"><i class="fas fa-receipt me-2"></i>หลักฐานการจอง</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking-list.php"><i class="fas fa-list me-2"></i>รายการจอง</a></li>
                    <li class="nav-item"><a class="nav-link active" href="market-list.php"><i class="fas fa-shop me-2"></i>แผงตลาด</a></li>
                    <li class="nav-item"><a class="nav-link" href="user-list.php"><i class="fas fa-users me-2"></i>ผู้ใช้งาน</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-2"></i> <?php echo strtoupper($_SESSION['username']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="user-profile.php"><i class="fas fa-user-cog me-2"></i>ตั้งค่าบัญชี</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-store-alt me-3"></i>รายการแผงตลาด</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStallModal">
                <i class="fas fa-plus me-2"></i>เพิ่มแผงใหม่
            </button>
        </div>
        
        <div class="market-table">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>รหัสแผง</th>
                            <th>รายละเอียด</th>
                            <th>ราคา</th>
                            <th>สถานะ</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['market_name']) ?></td>
                                <td><?= htmlspecialchars($row['market_detail']) ?></td>
                                <td class="price-column"><?= number_format($row['market_price'], 2) ?> บาท</td>
                                <td>
                                    <?php if ($row['status'] === 'ว่าง'): ?>
                                        <span class="status-available"><i class="fas fa-check-circle me-1"></i>ว่าง</span>
                                    <?php elseif ($row['status'] === 'จองแล้ว'): ?>
                                        <span class="status-booked"><i class="fas fa-clock me-1"></i>จองแล้ว</span>
                                    <?php else: ?>
                                        <span class="status-unavailable"><i class="fas fa-times-circle me-1"></i>ไม่ว่าง</span>
                                    <?php endif; ?>
                                </td>
                                <td class="action-buttons">
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">
                                        <i class="fas fa-edit"></i> แก้ไข
                                    </button>
                                    <a href="delete-stall.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('คุณแน่ใจว่าต้องการลบแผงนี้?')">
                                        <i class="fas fa-trash"></i> ลบ
                                    </a>
                                </td>
                            </tr>
                            
                            <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <form method="POST" action="edit-stall.php">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>แก้ไขแผงตลาด</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">ชื่อแผง</label>
                                                    <input type="text" class="form-control" name="market_name" value="<?= htmlspecialchars($row['market_name']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">รายละเอียด</label>
                                                    <textarea class="form-control" name="market_detail" rows="3" required><?= htmlspecialchars($row['market_detail']) ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">ราคา</label>
                                                    <input type="number" class="form-control" name="market_price" value="<?= htmlspecialchars($row['market_price']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">สถานะ</label>
                                                    <select class="form-select" name="status" required>
                                                        <option value="ว่าง" <?= $row['status'] === 'ว่าง' ? 'selected' : '' ?>>ว่าง</option>
                                                        <option value="จองแล้ว" <?= $row['status'] === 'จองแล้ว' ? 'selected' : '' ?>>จองแล้ว</option>
                                                        <option value="ไม่ว่าง" <?= $row['status'] === 'ไม่ว่าง' ? 'selected' : '' ?>>ไม่ว่าง</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>บันทึก</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i>ยกเลิก</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addStallModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="add-stall.php">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>เพิ่มแผงตลาดใหม่</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ชื่อแผง</label>
                            <input type="text" class="form-control" name="market_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">รายละเอียด</label>
                            <textarea class="form-control" name="market_detail" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ราคา</label>
                            <input type="number" class="form-control" name="market_price" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">สถานะ</label>
                            <select class="form-select" name="status" required>
                                <option value="ว่าง">ว่าง</option>
                                <option value="จองแล้ว">จองแล้ว</option>
                                <option value="ไม่ว่าง">ไม่ว่าง</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>บันทึก</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i>ยกเลิก</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>