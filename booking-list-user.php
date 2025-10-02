<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login-form.html");
    exit;
}

$username = $_SESSION['username'];

$sql = "SELECT b.id, b.booking_date, b.status AS booking_status, m.market_name, m.market_price
        FROM booking b
        JOIN marketlist m ON b.stall_id = m.id
        WHERE b.username = ?
        ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการจองของฉัน - Sunee Market</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="static/css/dashboard-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #003b95;
            --secondary-color: #f5b205;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
            color: #333;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .container {
            max-width: 1200px;
            padding-top: 2rem;
            padding-bottom: 3rem;
        }
        
        h2 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 2rem;
            padding-bottom: 0.75rem;
            border-bottom: 3px solid var(--secondary-color);
            display: inline-block;
        }
        
        .table-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            border: none;
            padding: 1rem;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(0, 59, 149, 0.05);
            transform: translateX(4px);
        }
        
        .table td, .table th {
            padding: 1rem;
            vertical-align: middle;
            border: none;
            border-bottom: 1px solid #eee;
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 500;
            border-radius: 8px;
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        
        .bg-warning {
            background-color: var(--warning-color) !important;
            color: #212529;
        }
        
        .bg-success {
            background-color: var(--success-color) !important;
        }
        
        .bg-danger {
            background-color: var(--danger-color) !important;
        }
        
        .bg-secondary {
            background-color: #6c757d !important;
        }
        
        .no-bookings {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
        }
        
        .no-bookings i {
            font-size: 3rem;
            color: #dee2e6;
            margin-bottom: 1rem;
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
        
        .price-column {
            font-weight: 500;
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .table-container {
                padding: 0;
                overflow-x: auto;
            }
            
            .table {
                min-width: 600px;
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
                <li class="nav-item"><a class="nav-link" href="stall-list-user.php"><i class="fas fa-store me-2"></i>จองแผง</a></li>
                <li class="nav-item"><a class="nav-link active" href="booking-list-user.php"><i class="fas fa-list me-2"></i>รายการจอง</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i> <span class="username-display"><?php echo strtoupper($username); ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="user-profile-user.php"><i class="fas fa-user-cog me-2"></i>ตั้งค่าบัญชี</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2><i class="fas fa-calendar-alt me-3"></i>รายการจองของฉัน</h2>
    
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>รหัสการจอง</th>
                    <th>ชื่อแผง</th>
                    <th>ราคา</th>
                    <th>วันที่จอง</th>
                    <th>สถานะ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>BK-<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td><?= htmlspecialchars($row['market_name']); ?></td>
                            <td class="price-column"><?= number_format($row['market_price'], 2); ?> บาท</td>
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
                                    $icon = match($status) {
                                        'รออนุมัติ' => 'clock',
                                        'อนุมัติ' => 'check-circle',
                                        'ไม่อนุมัติ' => 'times-circle',
                                        default => 'question-circle'
                                    };
                                ?>
                                <span class="badge bg-<?= $badge; ?>">
                                    <i class="fas fa-<?= $icon; ?> me-1"></i><?= $status; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-bookings">
                            <i class="far fa-calendar-times"></i>
                            <h5 class="mt-2">ไม่มีรายการจอง</h5>
                            <p class="text-muted">คุณยังไม่ได้ทำการจองแผงใดๆ</p>
                            <a href="stall-list-user.php" class="btn btn-primary mt-2">
                                <i class="fas fa-store me-2"></i>ไปจองแผง
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>