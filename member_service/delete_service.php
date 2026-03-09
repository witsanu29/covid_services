<?php
include '../config/db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM covid_services WHERE id = $id");
header("Location: ../index.php");
?>
