<?php
include '../config/db.php';

$stmt = $conn->prepare("INSERT INTO covid_services (
    full_name, cid, house_no, moo, tambon, amphur, province, phone, service_date, result
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssssssss",
    $_POST['full_name'],
    $_POST['cid'],
    $_POST['house_no'],
    $_POST['moo'],
    $_POST['tambon'],
    $_POST['amphur'],
    $_POST['province'],
    $_POST['phone'],
    $_POST['service_date'],
    $_POST['result']
);

$stmt->execute();
$stmt->close();
$conn->close();

header("Location: ../index.php");
exit();
?>
