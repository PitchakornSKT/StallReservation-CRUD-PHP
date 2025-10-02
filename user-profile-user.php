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
    <title>Dashboard</title>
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
                <a class="nav-link" href="stall-list-user.php">จอง</a>
                <li class="nav-item">
                <a class="nav-link" href="booking-list-user.php">รายการจอง</a>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php echo strtoupper($_SESSION['username']); ?>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="user-profile-user.php">ตั้งค่าบัญชี</a></li>
                    <li><a class="dropdown-item" href="logout.php">ออกจากระบบ</a></li>
                </ul>
                </li>
            </ul>
            </div>
        </div>
    </nav>


    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card profile-card">
                    <div class="card-body text-center">
                        <img src="static/images/users/<?php echo $user['profile_image'] ?? 'default.png'; ?>" 
                             class="profile-image" alt="โปรไฟล์">
                        <h4 class="mt-3"><?php echo htmlspecialchars($user['firstname']); ?></h4>
                        <p class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>ข้อมูลส่วนตัว</h4>
                    </div>
                    <div class="card-body">
                        <form action="update-profile.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">ชื่อ</label>
                                <input type="text" class="form-control" name="fisrtname" 
                                       value="<?php echo htmlspecialchars($user['firstname']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">อีเมล</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">เบอร์โทร</label>
                                <input type="tel" class="form-control" name="phone" 
                                       value="<?php echo htmlspecialchars($user['phone']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">รูปโปรไฟล์</label>
                                <input type="file" class="form-control" name="profile_image">
                            </div>
                            <button type="submit" class="btn btn-primary">อัพเดทโปรไฟล์</button>
                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>