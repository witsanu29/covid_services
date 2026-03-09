<?php
session_start();
include 'users/session_check.php'; // ปรับ path ให้ถูกต้องตามโฟลเดอร์ของคุณ
include '../config/db.php';
$_SESSION['last_activity'] = time();

// ถ้ายังไม่ได้ login ให้ redirect ไปหน้า login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit;
}

// ดึงข้อมูลจากฐานข้อมูลต่อได้เลย

$result = $conn->query("SELECT * FROM covid_services ORDER BY service_date DESC");
$q = $_GET['q'] ?? '';
$sql = "SELECT * FROM covid_services";
if ($q != '') {
  $q = $conn->real_escape_string($q);
  $sql .= " WHERE full_name LIKE '%$q%' OR cid LIKE '%$q%'";
}
$sql .= " ORDER BY service_date DESC";
$result = $conn->query($sql);

// รับค่าค้นหาวันที่
$search_date = $_GET['service_date'] ?? '';

// คำสั่ง SQL พร้อม filter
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
  <meta charset="UTF-8">
  <title>รายการผู้รับบริการ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .content-box {
      background: #fff;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      margin-bottom: 40px;
    }

    .table th, .table td {
      vertical-align: middle;
    }

    h4.title-header {
      font-weight: bold;
      color: #0d6efd;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="content-box">
    <h4 class="mb-4 text-center title-header">รายการข้อมูลผู้รับบริการตรวจ ATK</h4>
	
<div class="d-flex justify-content-between mb-3">
  <a href="../index.php" class="btn btn-outline-secondary">← กลับหน้าหลัก</a>
  <a href="../export/export_excel.php" class="btn btn-outline-info">📥 ส่งออก Excel</a>
</div>

	 <form method="get" class="row g-3 align-items-center mb-3">
  <div class="col-auto">
    <label for="service_date" class="col-form-label">ค้นหาวันที่รับบริการ:</label>
  </div>
  <div class="col-auto">
    <input type="date" name="service_date" id="service_date" class="form-control" value="<?= htmlspecialchars($search_date) ?>">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-primary">🔍 ค้นหา</button>
    <a href="list_service.php" class="btn btn-outline-secondary">รีเซ็ต</a>
  </div>
</form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle shadow-sm">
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
            <td><?= htmlspecialchars($row['cid'])?></td>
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
		<a href="edit_service.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
		<?php endif; ?>
		</td>

          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <td class="text-center">
            <a href="edit_service.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
            <a href="delete_service.php?id=<?= $row['id'] ?>" onclick="return confirm('ยืนยันการลบ?')" class="btn btn-danger btn-sm">ลบ</a>
          </td>
          <?php endif; ?>
        </tr>
        <?php endwhile ?>
      </tbody>
      </table>
    </div>
  </div>
</div>

    <?php include('../footer.php'); ?>
</body>
</html>
