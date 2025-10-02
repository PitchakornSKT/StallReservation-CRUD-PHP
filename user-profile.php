<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login-form.html");
    exit;
}

// ดึงข้อมูลผู้ใช้
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ผู้ใช้ - Sunee Market</title>
    <link rel="stylesheet" href="static/css/dashboard-style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profile-card {
            text-align: center;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .profile-card h4 {
            color: var(--primary-color);
            font-weight: 600;
            margin-top: 1rem;
        }
        
        .profile-card .text-muted {
            color: #6c757d;
        }
        
        .form-container {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #ced4da;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 59, 149, 0.25);
        }
        
        .upload-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #eee;
            margin: 0 auto;
            display: block;
            cursor: pointer;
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
                    <li class="nav-item"><a class="nav-link" href="market-list.php"><i class="fas fa-shop me-2"></i>แผงตลาด</a></li>
                    <li class="nav-item"><a class="nav-link" href="user-list.php"><i class="fas fa-users me-2"></i>ผู้ใช้งาน</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-2"></i> <?php echo strtoupper($_SESSION['username']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item active" href="user-profile.php"><i class="fas fa-user-cog me-2"></i>ตั้งค่าบัญชี</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card profile-card">
                    <div class="card-body">
                        <img src="static/images/users/<?php echo $user['profile_image'] ?? 'default.png'; ?>" 
                             class="upload-preview mb-3" id="profilePreview" alt="โปรไฟล์">
                        <h4><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['surname']); ?></h4>
                        <p class="text-muted mb-1">@<?php echo htmlspecialchars($user['username']); ?></p>
                        <p class="text-muted"><i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($user['email']); ?></p>
                        <p class="text-muted"><i class="fas fa-phone me-2"></i><?php echo htmlspecialchars($user['phone']); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="card form-container">
                    <div class="card-header">
                        <h4><i class="fas fa-user-edit me-2"></i>แก้ไขข้อมูลส่วนตัว</h4>
                    </div>
                    <div class="card-body">
                        <form action="update-profile.php" method="POST" enctype="multipart/form-data">
                            <input type="file" id="profileUpload" name="profile_image" class="d-none" accept="image/*">
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">ชื่อ</label>
                                    <input type="text" class="form-control" name="firstname" 
                                           value="<?php echo htmlspecialchars($user['firstname']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">นามสกุล</label>
                                    <input type="text" class="form-control" name="surname" 
                                           value="<?php echo htmlspecialchars($user['surname']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">อีเมล</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">เบอร์โทรศัพท์</label>
                                <input type="tel" class="form-control" name="phone" 
                                       value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">รหัสผ่านใหม่ (เว้นว่างหากไม่ต้องการเปลี่ยน)</label>
                                <input type="password" class="form-control" name="new_password" placeholder="••••••••">
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
                                <input type="password" class="form-control" name="confirm_password" placeholder="••••••••">
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>บันทึกการเปลี่ยนแปลง
                                </button>
                                <a href="logout.php" class="btn btn-outline-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('profilePreview').addEventListener('click', function() {
            document.getElementById('profileUpload').click();
        });
        
        document.getElementById('profileUpload').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('profilePreview').src = event.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</body>
</html>