<?php
session_start();
include 'config/db.php';

// รับค่าค้นหา วันที่รับบริการ (ถ้ามี)
$search_date = $_GET['service_date'] ?? '';

// ดึงข้อมูลจากฐานข้อมูล
if (!empty($search_date)) {
    $stmt = $conn->prepare("SELECT * FROM covid_services WHERE service_date = ? ORDER BY service_date DESC");
    $stmt->bind_param("s", $search_date);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM covid_services ORDER BY service_date DESC");
}

// ตรวจสอบสถานะ login
$logged_in = isset($_SESSION['user_id']);
$role = $_SESSION['role'] ?? '';

?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard รายการข้อมูลผู้รับบริการตรวจ ATK</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container py-4">
  <h3 class="mb-4 text-center">Dashboard รายการข้อมูลผู้รับบริการตรวจ ATK</h3>

  <?php if (!$logged_in): ?>
    <div class="alert alert-info text-center">
      กรุณา <a href="#" class="btn btn-primary btn-sm">เข้าสู่ระบบ</a> เพื่อเข้าถึงฟีเจอร์เพิ่มเติม
    </div>
  <?php endif; ?>


<!-- ส่วนหัวหรือก่อนเมนู -->
<?php if (isset($_SESSION['user_id'])): ?>
  <div class="alert alert-info mb-3">
    👋 สวัสดี <?= htmlspecialchars($_SESSION['fullname']) ?> 
  </div>
<?php endif; ?>

<!-- เมนูปุ่ม -->
<div class="d-flex gap-2 mb-3">
  <a href="member_service/add_service.php" class="btn btn-success mb-3">+ เพิ่มข้อมูล</a>
  
  <?php if (isset($_SESSION['user_id'])): ?>
  <div class="mb-3 text-end">
    <a href="export/export_excel.php" class="btn btn-outline-info">
      📥 ส่งออก Excel
    </a>
  </div>
<?php endif; ?>

<br>
 <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin'): ?>
  <a href="users/register.php" class="btn btn-warning mb-3">👥 สมาชิก</a>
<?php endif; ?>

<?php if (isset($_SESSION['user_id'])): ?>
  <a href="users/profile.php" class="btn btn-outline-primary mb-3">👤 โปรไฟล์</a>
<?php endif; ?>

  <a href="<?= isset($_SESSION['user_id']) ? 'users/logout.php' : 'users/login.php' ?>" 
     class="btn <?= isset($_SESSION['user_id']) ? 'btn-outline-secondary' : 'btn-outline-danger' ?> mb-3">
     <?= isset($_SESSION['user_id']) ? 'ออกจากระบบ' : '+ เข้าสู่ระบบ' ?>
  </a>
</div>




  <!-- ฟอร์มค้นหา วันที่รับบริการ -->
<?php if (isset($_SESSION['user_id'])): ?>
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
<?php endif; ?>


  <div class="table-responsive shadow-sm rounded bg-white p-3">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-primary text-center">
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
          <?php if ($logged_in && in_array($role, ['admin', 'user'])): ?>
          <th>จัดการ</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i = 1; 
        while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td class="text-center"><?= $i++ ?></td>
		  <td>
			<?php
			$fullName = htmlspecialchars($row['full_name']);
			$nameParts = explode(' ', $fullName);
			echo $nameParts[0] . ' xxxx'; // แสดงชื่อจริง + xxxx
			?>
		  </td>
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
          <?php if ($logged_in && in_array($role, ['admin', 'user'])): ?>
          <td class="text-center">
            <a href="member_service/edit_service.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
            <?php if ($role === 'admin'): ?>
              <a href="member_service/delete_service.php?id=<?= $row['id'] ?>" onclick="return confirm('ยืนยันการลบ?')" class="btn btn-danger btn-sm">ลบ</a>
            <?php endif; ?>
          </td>
          <?php endif; ?>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>


</div>
<div style="display: flex; justify-content: center; align-items: center; margin-top: 20px;">
  <?php include 'counter.php'; ?>
   <?php include('footer.php'); ?>
</div>
</body>
</html>
