<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: users/login.php");
    exit;
}

include '../config/db.php';

// ตั้งค่า header เพื่อให้เบราว์เซอร์ดาวน์โหลดเป็นไฟล์ Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=รายงานบริการโควิด_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// แสดงผลข้อมูลโดยใช้ HTML Table
echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse:collapse;'>";
echo "<thead>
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
</tr>
</thead>
<tbody>";

$i = 1;
$result = $conn->query("SELECT * FROM covid_services ORDER BY service_date DESC");
while ($row = $result->fetch_assoc()) {
    // ป้องกันการแสดงผลข้อมูลพิเศษ
    $full_name = htmlspecialchars($row['full_name']);
    $cid = htmlspecialchars($row['cid']);
    $house_no = htmlspecialchars($row['house_no']);
    $moo = htmlspecialchars($row['moo']);
    $tambon = htmlspecialchars($row['tambon']);
    $amphur = htmlspecialchars($row['amphur']);
    $province = htmlspecialchars($row['province']);
    $phone = htmlspecialchars($row['phone']);
    $service_date = date('d-m-Y', strtotime($row['service_date']));
    $result_status = htmlspecialchars($row['result']);

    echo "<tr>";
    echo "<td>" . $i++ . "</td>";
    echo "<td>$full_name</td>";
    echo "<td>$cid</td>";
    echo "<td>$house_no</td>";
    echo "<td>$moo</td>";
    echo "<td>$tambon</td>";
    echo "<td>$amphur</td>";
    echo "<td>$province</td>";
    echo "<td>$phone</td>";
    echo "<td>$service_date</td>";
    echo "<td>$result_status</td>";
    echo "</tr>";
}
echo "</tbody></table>";
exit;
?>
