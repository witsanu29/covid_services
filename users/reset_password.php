<?php
session_start();
include 'config/db.php';


$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $current_password = $_POST['current_password'] ?? '';
  $new_password = $_POST['new_password'] ?? '';
  $confirm_password = $_POST['confirm_password'] ?? '';
  $user_id = $_SESSION['user_id'];

  if ($new_password !== $confirm_password) {
    $error = "รหัสผ่านใหม่และการยืนยันไม่ตรงกัน";
  } else {
    // ตรวจสอบรหัสผ่านเดิม
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($hash);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current_password, $hash)) {
      $error = "รหัสผ่านเดิมไม่ถูกต้อง";
    } else {
      $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
      $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
      $update->bind_param("si", $new_hash, $user_id);
      if ($update->execute()) {
        $success = "เปลี่ยนรหัสผ่านสำเร็จ";
      } else {
        $error = "เกิดข้อผิดพลาดในการอัปเดตรหัสผ่าน";
      }
      $update->close();
    }
  }
}
?>


<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>เปลี่ยนรหัสผ่าน | COVID Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sarabun&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Sarabun', sans-serif; background: #f8f9fa; }
    .box { max-width: 500px; margin: 60px auto; background: #fff; border-radius: 1rem; box-shadow: 0 8px 24px rgba(0,0,0,0.12); padding: 2rem; }
  </style>
</head>
<body>
  <div class="box">
    <h4 class="mb-4 text-center text-primary">🔐 เปลี่ยนรหัสผ่าน</h4>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" action="reset_password.php">
      <div class="mb-3">
        <label for="current_password" class="form-label">รหัสผ่านเดิม</label>
        <input type="password" name="current_password" id="current_password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="new_password" class="form-label">รหัสผ่านใหม่</label>
        <input type="password" name="new_password" id="new_password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="confirm_password" class="form-label">ยืนยันรหัสผ่านใหม่</label>
        <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
      </div>
      <div class="d-flex justify-content-between">
        <a href="../index.php" class="btn btn-secondary">กลับ</a>
        <button type="submit" class="btn btn-primary">เปลี่ยนรหัสผ่าน</button>
      </div>
    </form>
  </div>
</body>
</html>
