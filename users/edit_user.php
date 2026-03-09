<?php
session_start();
include '../config/db.php';
include 'session_check.php';
$_SESSION['last_activity'] = time();

// ตรวจสอบสิทธิ์ admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// รับค่า id ผู้ใช้
$id = $_GET['id'] ?? 0;
$id = intval($id);

// ตรวจสอบว่ามีผู้ใช้คนนี้ไหม
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<div class='alert alert-danger'>ไม่พบผู้ใช้ที่ต้องการแก้ไข</div>";
    exit;
}

// เมื่อมีการ submit ฟอร์ม
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // อัปเดตข้อมูล
    $stmt = $conn->prepare("UPDATE users SET username = ?, fullname = ?, email = ?, role = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $username, $fullname, $email, $role, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: list_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>แก้ไขผู้ใช้งาน</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="card shadow-sm p-4" style="max-width: 600px; margin: auto;">
    <h4 class="mb-4 text-center">แก้ไขข้อมูลผู้ใช้งาน</h4>

    <form method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">ชื่อผู้ใช้ (Username)</label>
        <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" class="form-control" readonly>
      </div>

      <div class="mb-3">
        <label for="fullname" class="form-label">ชื่อ-นามสกุล</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($data['fullname']) ?>" class="form-control">
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">อีเมล</label>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" class="form-control">
      </div>

      <div class="mb-3">
        <label for="role" class="form-label">บทบาท (Role)</label>
        <label for="role" class="form-label">บทบาท (Role)</label>
        <select name="role" class="form-select" required>
          <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="user" <?= $data['role'] === 'user' ? 'selected' : '' ?>>User</option>
        </select>
      </div>

      <div class="d-flex justify-content-between">
        <a href="list_user.php" class="btn btn-secondary">← ย้อนกลับ</a>
        <button type="submit" class="btn btn-primary">บันทึกการเปลี่ยนแปลง</button>
      </div>
    </form>
  </div>
</div>

    <?php include('../footer.php'); ?>
</body>
</html>
