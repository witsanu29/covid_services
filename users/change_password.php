<?php
session_start();
include '../config/db.php';
include '../users/session_check.php'; // ตรวจสอบว่า login แล้ว
$_SESSION['last_activity'] = time();

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// เมื่อมีการส่งฟอร์ม
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // ตรวจสอบว่า new password กับ confirm ตรงกันไหม
    if ($new_password !== $confirm_password) {
        $error = "รหัสผ่านใหม่ไม่ตรงกัน";
    } else {
        // ดึงข้อมูลรหัสผ่านเก่าจากฐานข้อมูล
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($db_password);
        $stmt->fetch();
        $stmt->close();

        // ตรวจสอบรหัสผ่านเดิม
        if (!password_verify($old_password, $db_password)) {
            $error = "รหัสผ่านเดิมไม่ถูกต้อง";
        } else {
            // เข้ารหัสรหัสผ่านใหม่
            $hashed_new = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashed_new, $user_id);
            $stmt->execute();
            $stmt->close();
            $success = "เปลี่ยนรหัสผ่านเรียบร้อยแล้ว";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เปลี่ยนรหัสผ่าน</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="card shadow-sm p-4" style="max-width: 500px; margin: auto;">
    <h3 class="mb-4 text-center">เปลี่ยนรหัสผ่าน</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label for="old_password" class="form-label">รหัสผ่านเดิม</label>
        <input type="password" name="old_password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="new_password" class="form-label">รหัสผ่านใหม่</label>
        <input type="password" name="new_password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="confirm_password" class="form-label">ยืนยันรหัสผ่านใหม่</label>
        <input type="password" name="confirm_password" class="form-control" required>
      </div>

      <div class="d-flex justify-content-between">
        <a href="profile.php" class="btn btn-secondary">← ย้อนกลับ</a>
        <button type="submit" class="btn btn-primary">เปลี่ยนรหัสผ่าน</button>
      </div>
    </form>
  </div>
</div>

    <?php include('../footer.php'); ?>
</body>
</html>
