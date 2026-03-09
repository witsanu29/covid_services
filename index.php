<?php
//session_start();
include 'config/db.php';
$_SESSION['last_activity'] = time();

// ถ้ายังไม่ได้ login ให้ redirect ไปหน้า login
if (!isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
// ✅ รับค่าค้นหาก่อนใช้
$search_date = $_GET['service_date'] ?? '';

// ✅ ตรวจสอบว่ามีการค้นหาหรือไม่
if (!empty($search_date)) {
    $stmt = $conn->prepare("SELECT * FROM covid_services WHERE service_date = ? ORDER BY service_date DESC");
    $stmt->bind_param("s", $search_date);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM covid_services ORDER BY service_date DESC");
}
?>


<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>� ระบบรับบริการโควิด</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Google Fonts: Sarabun (รองรับภาษาไทย) -->
  <link href="https://fonts.googleapis.com/css2?family=Sarabun&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Sarabun', sans-serif;
      background: #f8f9fa;
    }
    h2 {
      color: #0d6efd;
    }
    .table thead {
      background-color: #e3f2fd;
    }
    .btn-success {
      background-color: #198754;
    }
    .btn-warning {
      color: #000;
    }

    /* เพิ่มกรอบและมิติให้ container หลัก */
    .content-box {
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
      padding: 2rem;
      margin-top: 1rem;
      margin-bottom: 2rem;
    }

    /* เพิ่มเงาและขอบโค้งให้ตาราง */
    table.table {
      border-radius: 0.8rem;
      overflow: hidden;
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
      background-color: #fff;
    }

    /* เงาเล็กๆใต้แถวเวลาชี้เมาส์ */
    table.table tbody tr:hover {
      background-color: #f1f7ff;
      box-shadow: inset 0 0 10px rgba(13,110,253,0.1);
      transition: background-color 0.3s ease;
    }
  </style>
</head>
<body class="container py-4">

  <h2 class="mb-3">📋 ระบบเก็บข้อมูล  การรับบริการ ตรวจ Covid-19 รพ.สต.หนองระเวียง อ.พิมาย </h2>





<!-- 🔍 ฟอร์มค้นหาวันที่ -->
<form method="get" class="row g-2 align-items-center mb-3">
  <div class="col-auto">
    <label for="service_date" class="col-form-label">ค้นหาวันที่รับบริการ:</label>
  </div>
  <div class="col-auto">
    <input type="date" name="service_date" id="service_date" value="<?= htmlspecialchars($search_date) ?>" class="form-control">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-primary">🔍 ค้นหา</button>
    <a href="index.php" class="btn btn-outline-secondary">รีเซ็ต</a>
  </div>
</form>


 <!-- ใส่กรอบ + เงา รอบตารางและเนื้อหา -->
<div class="content-box">
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="text-center table-primary">
        <tr>
          <th>ลำดับ</th>
          <th>ชื่อ-สกุล</th>
          <th>เลขบัตร</th>
          <th>บ้านเลขที่</th>
		  <th>หมู่</th>          
		  <th>ตำบล</th>
		  <th>อำเภอ</th>
		  <th>จังหวัด</th>
          <th>เบอร์โทร</th>
          <th>วันที่รับบริการ</th>
          <th>ผลตรวจ</th>
<?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'user'])): ?>
  <th>user จัดการ</th>
<?php endif; ?>
<?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin'])): ?>
  <th>admin จัดการ</th>
<?php endif; ?>


		    </tr>
      </thead>
      <tbody>
        <?php $i=1; while($row = $result->fetch_assoc()): ?>
        <tr>
          <td class="text-center"><?= $i++ ?></td>
          <td><?= htmlspecialchars($row['full_name']) ?></td>
          <td><?= substr(htmlspecialchars($row['cid']), 0, 6) . 'xxxxxxx' ?></td>
          <td><?= htmlspecialchars($row['house_no']) ?></td>
		  <td><?= htmlspecialchars($row['moo']) ?></td>
		  <td><?= htmlspecialchars($row['tambon']) ?></td>
		  <td><?= htmlspecialchars($row['amphur']) ?></td>
		  <td><?= htmlspecialchars($row['province']) ?></td>

          <td><?= htmlspecialchars($row['phone']) ?></td>
          <td class="text-center"><?= date('d-m-Y', strtotime($row['service_date'])) ?></td>
          <td class="text-center">
            <?php if ($row['result'] == 'พบเชื้อ'): ?>
              <span class="badge bg-danger">พบเชื้อ</span>
            <?php else: ?>
              <span class="badge bg-success">ไม่พบเชื้อ</span>
            <?php endif; ?>
          </td>

			<td>
		<?php
			// สมมติว่า $_SESSION['user_id'] = รหัสผู้ใช้ปัจจุบัน
			// และ $_SESSION['role'] = บทบาท ('admin' หรือ 'user' เป็นต้น)
			$current_user_id = $_SESSION['user_id'];
			$current_role = $_SESSION['role'];
			?>

		<?php if ($current_role === 'user' || $row['user_id'] == $current_user_id): ?>
		<a href="member_service/edit_service.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
		<?php endif; ?>
		</td>

          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <td class="text-center">
            <a href="member_service/edit_service.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
            <a href="member_service/delete_service.php?id=<?= $row['id'] ?>" onclick="return confirm('ยืนยันการลบ?')" class="btn btn-danger btn-sm">ลบ</a>
          </td>
          <?php endif; ?>
        </tr>
        <?php endwhile ?>
      </tbody>
    </table>
  </div>
</div>

<div style="display: flex; justify-content: center; align-items: center; margin-top: 20px;">
  <?php include 'counter.php'; ?>
</div>

    <?php include('footer.php'); ?>
</body>
</html>
