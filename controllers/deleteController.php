<?php
include '../database/db.php'; // your DB connection file
session_start();

if (!isset($_GET['id'])) {
    die("Invalid request: ID missing");
}

$id = intval($_GET['id']); // security: convert to integer

// Delete query
$sql = "DELETE FROM job_applications WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: ../dashboard?msg=deleted");
    exit;
} else {
    echo "Error deleting record: " . $conn->error;
}
?>