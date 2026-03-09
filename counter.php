<?php
// ไฟล์เก็บจำนวนผู้เข้าชม
$counter_file = 'counter.txt';

// รับ IP ผู้เข้าชม
$visitor_ip = $_SERVER['REMOTE_ADDR'];

// session ใช้กันนับซ้ำในการรีเฟรช
session_start();
if (!isset($_SESSION['has_counted'])) {
    $_SESSION['has_counted'] = true;

    // ถ้าไม่มีไฟล์ให้สร้างขึ้นมา
    if (!file_exists($counter_file)) {
        file_put_contents($counter_file, 0);
    }

    // อ่านค่าเก่า + เพิ่ม 1
    $count = (int)file_get_contents($counter_file);
    $count++;
    file_put_contents($counter_file, $count);
} else {
    // ถ้านับไปแล้วในการเยี่ยมชมรอบนี้ (session นี้)
    $count = (int)file_get_contents($counter_file);
}
?>

<!-- แสดงผล -->
<div style="margin-top: 10px; display: flex; gap: 20px; align-items: center;">
  <div>👁️ เข้าชมทั้งหมด: <strong><?= $count ?></strong> ครั้ง</div>
  <div>🌐 IP ของคุณ: <strong><?= $visitor_ip ?></strong></div>
</div>
