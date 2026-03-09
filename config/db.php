<?php
$host = "localhost";
$user = "sa";
$pass = "sa";
$db = "covid_db";

// เชื่อมต่อพร้อมกำหนด charset เป็น utf8mb4 ทันที
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// เซต charset เพื่อรองรับภาษาไทยและ emoji
$conn->set_charset("utf8mb4");
?>
