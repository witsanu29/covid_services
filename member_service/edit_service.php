<?php
session_start();
include '../users/session_check.php'; // ปรับ path ให้ถูกต้องตามโฟลเดอร์ของคุณ
include '../config/db.php';
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit;
}


$id = $_GET['id'];
$data = $conn->query("SELECT * FROM covid_services WHERE id = $id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>แก้ไขข้อมูลผู้รับบริการ</title>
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
          <li class="nav-item"><a href="list_service.php" class="nav-link">รายการผู้รับบริการ</a></li>
          <br>
          <li class="nav-item"><a href="#" class="nav-link">ออกจากระบบ</a></li>
        </ul>
      </nav>

      <!-- Main Content -->
      <main class="col-md-9 col-lg-10 py-4">
        <div class="form-container shadow-sm bg-white p-4 rounded">
          <h3 class="mb-4 text-center">แก้ไขข้อมูลผู้รับบริการ</h3>

          <form action="update_service.php" method="post">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <div class="mb-3">
              <label class="form-label">ชื่อ-สกุล</label>
              <input type="text" name="full_name" value="<?= htmlspecialchars($data['full_name']) ?>" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">เลขบัตรประชาชน</label>
              <input type="text" name="cid" maxlength="13" value="<?= htmlspecialchars($data['cid']) ?>" class="form-control" required>
            </div>

            <div class="row">
              <div class="mb-3 col-md-6">
                <label class="form-label">บ้านเลขที่</label>
                <input type="text" name="house_no" value="<?= htmlspecialchars($data['house_no']) ?>" class="form-control" required>
              </div>
              <div class="mb-3 col-md-6">
                <label class="form-label">หมู่</label>
                <input type="text" name="moo" value="<?= htmlspecialchars($data['moo']) ?>" class="form-control" required>
              </div>

              <div class="mb-3 col-md-6">
                <label class="form-label">ตำบล</label>
                <input type="text" name="tambon" value="<?= htmlspecialchars($data['tambon']) ?>" class="form-control" required>
              </div>
              <div class="mb-3 col-md-6">
                <label class="form-label">อำเภอ</label>
                <input type="text" name="amphur" value="<?= htmlspecialchars($data['amphur']) ?>" class="form-control" required>
              </div>

              <div class="mb-3 col-md-6">
                <label class="form-label">จังหวัด</label>
                <input type="text" name="province" value="<?= htmlspecialchars($data['province']) ?>" class="form-control" required>
              </div>
              <div class="mb-3 col-md-6"></div>
            </div>

            <div class="row">
              <div class="mb-3 col-md-6">
                <label class="form-label">เบอร์โทร</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($data['phone']) ?>" class="form-control" required>
              </div>
              <div class="mb-3 col-md-6">
                <label class="form-label">วันที่รับบริการ</label>
                <input type="date" name="service_date" value="<?= htmlspecialchars($data['service_date']) ?>" class="form-control" required>
              </div>

              <div class="mb-3 col-md-6">
                <label class="form-label">ผลการตรวจ</label>
                <select name="result" class="form-select">
                  <option value="ไม่พบเชื้อ" <?= $data['result'] == 'ไม่พบเชื้อ' ? 'selected' : '' ?>>ไม่พบเชื้อ</option>
                  <option value="พบเชื้อ" <?= $data['result'] == 'พบเชื้อ' ? 'selected' : '' ?>>พบเชื้อ</option>
                </select>
              </div>
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary px-4">อัปเดต</button>
              <a href="../index.php" class="btn btn-secondary px-4">กลับ</a>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
      <?php include('../footer.php'); ?>
</body>
</html>
