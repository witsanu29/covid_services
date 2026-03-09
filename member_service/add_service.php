<?php
//session_start();
include '../users/session_check.php'; // ปรับ path ให้ถูกต้องตามโฟลเดอร์ของคุณ
include '../config/db.php';
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit;
}

$house_no = $_POST['house_no'];
$moo = $_POST['moo'];
$tambon = $_POST['tambon'];
$amphur = $_POST['amphur'];
$province = $_POST['province'];

?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เพิ่มข้อมูลผู้รับบริการ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      background-color: #f5f5f5;
    }
    .sidebar {
      min-height: 100vh;
      background-color: #343a40;
      color: white;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: #495057;
      display: block;
      padding-left: 1rem;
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
          <li class="nav-item"><a href="../index.php" class="nav-link">กลับหน้าหลัก</a></li>
        </ul>
      </nav>

      <!-- Main Content -->
      <main class="col-md-9 col-lg-10 py-4">
        <div class="form-container shadow-sm bg-white p-4 rounded">
          <h3 class="mb-4 text-center">เพิ่มข้อมูลผู้รับบริการ</h3>
          <form action="save_service.php" method="post">
            <div class="row">
              <div class="mb-3 col-md-6">
                <label for="full_name" class="form-label">ชื่อ-นามสกุล:</label>
                <input type="text" id="full_name" name="full_name" class="form-control" required />
              </div>
              <div class="mb-3 col-md-6">
                <label for="cid" class="form-label">เลขบัตรประชาชน:</label>
                <input type="text" id="cid" name="cid" maxlength="13" class="form-control" required />
              </div>

              <div class="mb-3 col-md-6">
                <label for="house_no" class="form-label">บ้านเลขที่:</label>
                <input type="text" id="house_no" name="house_no" class="form-control" required>
              </div>
              <div class="mb-3 col-md-6">
                <label for="moo" class="form-label">หมู่:</label>
                <input type="text" id="moo" name="moo" class="form-control" required>
              </div>

              <div class="mb-3 col-md-6">
                <label for="tambon" class="form-label">ตำบล:</label>
                <input type="text" id="tambon" name="tambon" class="form-control" required>
              </div>
              <div class="mb-3 col-md-6">
                <label for="amphur" class="form-label">อำเภอ:</label>
                <input type="text" id="amphur" name="amphur" class="form-control" required>
              </div>

              <div class="mb-3 col-md-6">
                <label for="province" class="form-label">จังหวัด:</label>
                <input type="text" id="province" name="province" class="form-control" required>
              </div>
              <div class="mb-3 col-md-6">
                <label for="phone" class="form-label">เบอร์โทร:</label>
                <input type="text" id="phone" name="phone" class="form-control" required />
              </div>

              <div class="mb-3 col-md-6">
                <label for="service_date" class="form-label">วันที่รับบริการ:</label>
                <input type="date" id="service_date" name="service_date" class="form-control" required />
              </div>
              <div class="mb-3 col-md-6">
                <label for="result" class="form-label">ผลการตรวจ:</label>
                <select id="result" name="result" class="form-select">
                  <option value="ไม่พบเชื้อ">ไม่พบเชื้อ</option>
                  <option value="พบเชื้อ">พบเชื้อ</option>
                </select>
              </div>
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary px-4">บันทึก</button>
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