<?php
session_start();
require 'config.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: login-form.html");
    exit;
}

$sql = "SELECT id, username, firstname, surname, email, phone, role, profile_image FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผู้ใช้งาน</title>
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
                <a class="nav-link" href="booking-list.php">รายการจอง</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="market-list.php">รายการแผงตลาด</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active" href="user-list.php">ผู้ใช้งาน</a>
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
        <h2 class="mb-4">รายการผู้ใช้งาน</h2>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อผู้ใช้</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>อีเมล</th>
                    <th>เบอร์โทร</th>
                    <th>บทบาท</th>
                    <th>การดำเนินการ</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['firstname'] . ' ' . $row['surname']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editUserModal" 
                                    data-id="<?php echo $row['id']; ?>" 
                                    data-username="<?php echo $row['username']; ?>" 
                                    data-firstname="<?php echo $row['firstname']; ?>"
                                    data-surname="<?php echo $row['surname']; ?>"
                                    data-email="<?php echo $row['email']; ?>"
                                    data-phone="<?php echo $row['phone']; ?>"
                                    data-role="<?php echo $row['role']; ?>"
                                    data-profile_image="<?php echo $row['profile_image']; ?>">แก้ไข</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">แก้ไขข้อมูลผู้ใช้งาน</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm" method="POST" action="edit-user.php">
                        <input type="hidden" id="userId" name="user_id">
                        <div class="mb-3">
                            <label for="username" class="form-label">ชื่อผู้ใช้</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="firstname" class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" id="firstname" name="firstname" required>
                        </div>
                        <div class="mb-3">
                            <label for="surname" class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" id="surname" name="surname" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">อีเมล</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">เบอร์โทร</label>
                            <input type="text" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">บทบาท</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="admin">ผู้ดูแลระบบ</option>
                                <option value="user">ผู้ใช้งาน</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">อัปเดต</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var editUserModal = document.getElementById('editUserModal');
        editUserModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var userId = button.getAttribute('data-id');
            var username = button.getAttribute('data-username');
            var firstname = button.getAttribute('data-firstname');
            var surname = button.getAttribute('data-surname');
            var email = button.getAttribute('data-email');
            var phone = button.getAttribute('data-phone');
            var role = button.getAttribute('data-role');
            var profileImage = button.getAttribute('data-profile_image');
            
            document.getElementById('userId').value = userId;
            document.getElementById('username').value = username;
            document.getElementById('firstname').value = firstname;
            document.getElementById('surname').value = surname;
            document.getElementById('email').value = email;
            document.getElementById('phone').value = phone;
            document.getElementById('role').value = role;
            document.getElementById('profile_image').value = profileImage;
        });
    </script>
</body>
</html>
