<?php
include '../users/session_check.php'; // ปรับ path ให้ถูกต้องตามโฟลเดอร์ของคุณ
include '../config/db.php';
$_SESSION['last_activity'] = time();

$full_name = $_POST['full_name'];
$cid = $_POST['cid'];
$phone = $_POST['phone'];
$service_date = $_POST['service_date'];
$result = $_POST['result'];
$id = $_POST['id'];

$house_no = $_POST['house_no'];
$moo = $_POST['moo'];
$tambon = $_POST['tambon'];
$amphur = $_POST['amphur'];
$province = $_POST['province'];

$stmt = $conn->prepare("UPDATE covid_services 
    SET full_name = ?, cid = ?, phone = ?, service_date = ?, result = ?,
        house_no = ?, moo = ?, tambon = ?, amphur = ?, province = ?
    WHERE id = ?");

$stmt->bind_param("ssssssssssi", 
    $full_name, $cid, $phone, $service_date, $result,
    $house_no, $moo, $tambon, $amphur, $province, $id);

$stmt->execute();
$stmt->close();

header("Location: ../index.php");
exit;
?>
