<?php
session_start();
include '../config/db.php';
include '../users/session_check.php';

// ✅ ตรวจสอบสิทธิ์ว่าเป็น admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// ✅ รับค่า id จาก URL
$id = $_GET['id'] ?? null;
$id = intval($id);

// ป้องกันการลบตัวเอง
if ($id == $_SESSION['user_id']) {
    echo "<script>alert('ไม่สามารถลบบัญชีของตนเองได้'); window.location='list_user.php';</script>";
    exit;
}

// ✅ ตรวจสอบว่าผู้ใช้มีอยู่จริง
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    echo "<script>alert('ไม่พบผู้ใช้งานที่ต้องการลบ'); window.location='list_user.php';</script>";
    exit;
}

// ✅ ดำเนินการลบ
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// ✅ กลับไปยังหน้ารายชื่อผู้ใช้
header("Location: list_user.php");
exit;
?>
