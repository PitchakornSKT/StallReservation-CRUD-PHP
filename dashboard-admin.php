    <?php
    session_start();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: login-form.html");
        exit;
    }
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
                <a class="nav-link active" href="stall-list.php">จอง</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#">ยืนยันการจอง</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="booking-list.php">รายการจอง</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="market-list.php">รายการแผงตลาด</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#">ผู้ใช้งาน</a>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php echo strtoupper($_SESSION['username']); ?>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">ตั้งค่าบัญชี</a></li>
                    <li><a class="dropdown-item" href="logout.php">ออกจากระบบ</a></li>
                </ul>
                </li>
            </ul>
            </div>
        </div>
        </nav>


        <!-- Script -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
