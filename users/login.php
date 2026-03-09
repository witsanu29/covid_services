<?php
session_start();
include '../config/db.php';
$_SESSION['last_activity'] = time();


// ถ้ามี session อยู่แล้ว redirect ไปหน้า index
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "กรุณากรอกชื่อผู้ใช้และรหัสผ่าน";
    } else {
        $stmt = $conn->prepare("SELECT id, password, fullname, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                // เข้าสู่ระบบสำเร็จ
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $username;
                $_SESSION['fullname'] = $row['fullname'];
                $_SESSION['role'] = $row['role'];  // เพิ่มตรงนี้
                header("Location: ../index.php");
                exit;
            } else {
                $error = "รหัสผ่านไม่ถูกต้อง";
            }
        } else {
            $error = "ไม่พบชื่อผู้ใช้นี้";
        }
        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>เข้าสู่ระบบ | covid_services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Sarabun', sans-serif;
      background: linear-gradient(120deg, #dbeafe, #eff6ff);
      height: 100vh;
    }
    .login-box {
      max-width: 420px;
      margin: auto;
      margin-top: 60px;
      background: #fff;
      padding: 2rem;
      border-radius: 1.2rem;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      animation: fadeIn 0.8s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .login-logo {
      display: block;
      margin: 0 auto 1rem;
      width: 80px;
    }
    .form-label {
      font-weight: 600;
    }
    .btn-primary {
      background-color: #0d6efd;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0b5ed7;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <!-- โลโก้ (ถ้ามี) -->
    <img src="../assets/logo.png" alt="Logo" class="login-logo" onerror="this.style.display='none'">

    <!-- หัวเรื่องแบบ 2 บรรทัด -->
    <h4 class="text-center text-primary mb-3">
      <div>เข้าสู่ระบบ</div>
      <div class="text-secondary">ผู้รับบริการตรวจ Covid-19</div>
    </h4>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="mb-3">
        <label for="username" class="form-label">ชื่อผู้ใช้</label>
        <input type="text" class="form-control" id="username" name="username" required autofocus>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">รหัสผ่าน</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
		<div class="d-flex gap-2 mt-3">
			<button type="submit" class="btn btn-primary w-100 py-2">เข้าสู่ระบบ</button>
			<a href="../index.php" class="btn btn-secondary w-100 py-2">กลับ</a>
		</div>
    </form>

    <!-- เครดิตเล็กๆ ด้านล่าง -->
    <p class="text-center text-muted mt-3" style="font-size: 0.85rem;">&copy; <?= date('Y') ?> ระบบเก็บข้อมูล การรับบริการ ตรวจ Covid-19 รพ.สต.หนองระเวียง อ.พิมาย : เวอร์ชัน : 1.1</p>
  </div>

</body>
</html>