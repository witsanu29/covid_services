<?php
session_start();
include '../config/db.php';
include '../users/session_check.php'; // ตรวจสอบการ login
$_SESSION['last_activity'] = time();

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// ถ้า POST แล้ว ให้ update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);

    // อัปเดตฐานข้อมูล
    $stmt = $conn->prepare("UPDATE users SET fullname = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $fullname, $email, $user_id);
    $stmt->execute();

    // กลับไปหน้า profile
    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>แก้ไขโปรไฟล์</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="card shadow-sm p-4" style="max-width: 600px; margin: auto;">
    <h3 class="mb-4 text-center">แก้ไขโปรไฟล์</h3>

    <form method="POST">
      <div class="mb-3">
        <label for="fullname" class="form-label">ชื่อ-นามสกุล</label>
        <input type="text" name="fullname" id="fullname" class="form-control"
               value="<?= htmlspecialchars($user['fullname'] ?? '') ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">อีเมล</label>
        <input type="email" name="email" id="email" class="form-control"
               value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
      </div>

      <div class="d-flex justify-content-between">
        <a href="profile.php" class="btn btn-secondary">← ย้อนกลับ</a>
        <button type="submit" class="btn btn-primary">บันทึก</button>
      </div>
    </form>
  </div>
</div>

    <?php include('../footer.php'); ?>
</body>
</html>
