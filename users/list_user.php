<?php
session_start();
include '../config/db.php';
include '../users/session_check.php'; // ตรวจสอบว่า login แล้ว
$_SESSION['last_activity'] = time();

// ตรวจสอบสิทธิ์ admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// ดึงข้อมูลผู้ใช้ทั้งหมด
$sql = "SELECT * FROM users ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>รายการผู้ใช้งาน</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="card shadow-sm p-4">
    <h4 class="mb-4 text-center">รายการผู้ใช้งานระบบ</h4>

    <div class="d-flex justify-content-between mb-3">
      <a href="../index.php" class="btn btn-secondary">← กลับ</a>
      <a href="register.php" class="btn btn-success">+ เพิ่มผู้ใช้</a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary text-center">
          <tr>
            <th>ลำดับ</th>
            <th>ชื่อผู้ใช้</th>
            <th>ชื่อ-นามสกุล</th>
            <th>อีเมล</th>
            <th>บทบาท</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td class="text-center"><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['fullname'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
            <td class="text-center"><?= htmlspecialchars($row['role']) ?></td>
            <td class="text-center">
              <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
              <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบผู้ใช้?')">ลบ</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

    <?php include('../footer.php'); ?>
</body>
</html>
