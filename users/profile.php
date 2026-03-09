<?php
session_start();
include '../config/db.php';
include '../users/session_check.php'; // ตรวจสอบการ login
$_SESSION['last_activity'] = time();

// ดึงข้อมูลผู้ใช้จากฐานข้อมูล
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>โปรไฟล์ผู้ใช้งาน</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="card shadow-sm p-4" style="max-width: 600px; margin: auto;">
    <h3 class="mb-4 text-center">โปรไฟล์ผู้ใช้งาน</h3>

    <table class="table">
      <tr>
        <th>ชื่อผู้ใช้:</th>
        <td><?= htmlspecialchars($user['username']) ?></td>
      </tr>
      <tr>
        <th>ชื่อ-นามสกุล:</th>
        <td><?= htmlspecialchars($user['fullname'] ?? '-') ?></td>
      </tr>
      <tr>
        <th>อีเมล:</th>
        <td><?= htmlspecialchars($user['email'] ?? '-') ?></td>
      </tr>
      <tr>
        <th>บทบาท:</th>
        <td><?= htmlspecialchars($user['role']) ?></td>
      </tr>
    </table>

    <div class="d-flex justify-content-between mt-4">
     
	 <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin'): ?>
	<a href="register.php" class="btn btn-secondary">← กลับ</a>
	<?php endif; ?>

      <div>
        <a href="edit_profile.php" class="btn btn-warning">แก้ไขโปรไฟล์</a>
        <a href="#" class="btn btn-outline-danger">เปลี่ยนรหัสผ่าน</a>
		<a href="../index.php" class="btn btn-outline-info">กลับหน้าหลัก</a>
      </div>
    </div>
  </div>
</div>

    <?php include('../footer.php'); ?>
</body>
</html>
