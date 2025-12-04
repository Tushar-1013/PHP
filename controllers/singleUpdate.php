<?php
include __DIR__ . '/sessionCheck.php';
include __DIR__ . '/../database/db.php';


$id = $_GET['id'];

$execute = "SELECT * FROM job_applications WHERE id = $id;";

$data = $conn->query($execute);
$data = $data->fetch_assoc();


?>