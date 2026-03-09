<?php
session_start();

// กำหนดระยะเวลา timeout (หน่วยเป็นวินาที)
$timeout_duration = 20 * 60; // 20 นาที

// ถ้าไม่มี session user_id → ยังไม่ login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit;
}

// ตรวจสอบว่า session หมดอายุหรือไม่
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    // ลบ session แล้ว redirect ไป login
    session_unset();
    session_destroy();
    header("Location: ../users/login.php?timeout=1");
    exit;
}

// อัปเดตเวลา activity ล่าสุดทุกครั้งที่เข้าหน้าใหม่
$_SESSION['last_activity'] = time();
?>
