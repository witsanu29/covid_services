<?php


include '../config/db.php';
$_SESSION['last_activity'] = time();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    // ป้องกัน role ที่ไม่ถูกต้อง
    if (!in_array($role, ['admin', 'user'])) {
        $role = 'user';
    }

    if ($username === '' || $fullname === '' || $password === '' || $confirm_password === '') {
        $error = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    } elseif ($password !== $confirm_password) {
        $error = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
    } else {
        // เช็คว่ามี username นี้ในระบบแล้วหรือยัง
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "ชื่อผู้ใช้นี้ถูกใช้งานแล้ว กรุณาเลือกชื่ออื่น";
        } else {


// บันทึกข้อมูล
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt_insert = $conn->prepare("INSERT INTO users (username, password, fullname, role) VALUES (?, ?, ?, ?)");
if ($stmt_insert === false) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}
$stmt_insert->bind_param("ssss", $username, $hash, $fullname, $role);
if ($stmt_insert->execute()) {
    $success = "สมัครสมาชิกสำเร็จ คุณสามารถ <a href='login.php'>เข้าสู่ระบบ</a> ได้เลย";

if ($stmt_insert->execute()) {
    // ตั้งค่า session หลังสมัครเสร็จ
    $_SESSION['user_id'] = $conn->insert_id;
    $_SESSION['username'] = $username;
    $_SESSION['fullname'] = $fullname;
    $_SESSION['role'] = $role;

    // ส่งไปหน้า index.php
    header("Location: ../index.php");
    exit;
} else {
    die("Execute failed: " . htmlspecialchars($stmt_insert->error));
}

}
$stmt_insert->close();
        }
        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="th">
<head>
	<meta charset="utf-8" />
	<title>สมัครสมาชิก | covid_services</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      min-height: 100vh;
      background-color: #343a40;
      color: white;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 10px;
      text-decoration: none;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #495057;
      border-left: 4px solid #0d6efd;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">

      <!-- Sidebar -->
      <nav class="col-md-3 col-lg-2 sidebar d-flex flex-column p-3">
        <h4 class="text-white mb-4">เมนูระบบ</h4>
        <ul class="nav flex-column">
          <li class="nav-item"><a href="#" class="nav-link">หน้าแรก</a></li>
          <li class="nav-item"><a href="profile.php" class="nav-link">โปร์ไฟล์</a></li>
		  <li class="nav-item"><a href="list_user.php" class="nav-link">รายชื่อสมาชิก</a></li>
          <br>
          <li class="nav-item"><a href="../index.php" class="nav-link">กลับหน้าหลัก</a></li>
        </ul>
      </nav>
	  

      <!-- Main Content -->
      <main class="col-md-9 col-lg-10 py-4">
        <div class="form-container shadow-sm bg-white p-4 rounded">
    <h3 class="mb-4 text-center">สมัครสมาชิกใหม่</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form action=" " method="post" novalidate>
      <div class="mb-3">
        <label for="fullname" class="form-label">ชื่อ-สกุล</label>
        <input type="text" id="fullname" name="fullname" class="form-control" required value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" />
      </div>

      <div class="mb-3">
        <label for="username" class="form-label">ชื่อผู้ใช้</label>
        <input type="text" id="username" name="username" class="form-control" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" />
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">รหัสผ่าน</label>
        <input type="password" id="password" name="password" class="form-control" required />
      </div>

      <div class="mb-3">
        <label for="confirm_password" class="form-label">ยืนยันรหัสผ่าน</label>
        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required />
      </div>

      <div class="mb-3">
        <label for="role" class="form-label">บทบาทผู้ใช้</label>
        <select id="role" name="role" class="form-select" required>
          <option value="user" <?= (($_POST['role'] ?? '') === 'user') ? 'selected' : '' ?>>User</option>
          <option value="admin" <?= (($_POST['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary w-100">สมัครสมาชิก</button>
    </form>

    <p class="mt-3 text-center">
      มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบที่นี่</a>
    </p>
  </main>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
      <?php include('../footer.php'); ?>
</body>
</html>