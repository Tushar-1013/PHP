<?php
session_start();
include __DIR__ . '/../database/db.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email == '' || $password == '') {
    exit;
}

$execute = "SELECT * FROM users WHERE email = '$email'";
$checkExisting = $conn->query($execute);

if ($checkExisting->num_rows == 1) {
    $user = $checkExisting->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['user_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['id'] = $user['user_id'];

        header("Location: /PHP/home");
        exit();
    } else {
        echo "invalid email or password";
    }

}



?>