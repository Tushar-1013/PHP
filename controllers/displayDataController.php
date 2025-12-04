<?php

include __DIR__ . '/sessionCheck.php';
include __DIR__ . '/../database/db.php';

$page = isset($_GET['url']) ? $_GET['url'] : 'home';

$id = $_SESSION['id'];
$user = $_SESSION['email'];
$execute = "SELECT * FROM job_applications WHERE user_id = '$id'";

$data = $conn->query($execute);

if ($data->num_rows >= 1) {
    if ($page != 'dashboard') {
        header("Location: /PHP/dashboard");
    }
} else {
    echo "no data found";
}

?>