<?php

include __DIR__ . '/sessionCheck.php';
include __DIR__ . '/../database/db.php';

$id = $_SESSION['id'];
$dataId = $_GET['id'] ?? '';


$execute = "SELECT * FROM job_applications WHERE id = $dataId;";

$data = $conn->query($execute);
// echo "hii";
$data = $data->fetch_assoc();

if (!$data) {
    echo "There are no applications to update";
    exit;
}

header("Location: /PHP/update?id{$dataId}");


?>