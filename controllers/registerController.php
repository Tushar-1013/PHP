<?php

include __DIR__ . '/../database/db.php';

    //Getting values from the form 
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm'] ?? '';

    //validaring the recieved data
    if($username == ''|| $email== '' || $password == '' || $confirmPassword =='' ){ 
        exit;
    }

    if($password != $confirmPassword){  
        exit;
    }
    

    //Setting query to check existing user if data entered is correct
    $execute ="SELECT email FROM users WHERE email = '$email'";
    $checkExisting = $conn->query($execute);


    //check for the existing user of data record
    if($checkExisting ->num_rows > 0){
        echo "User already exsists";
    }

    //hashing of pass
    $hashedPass = password_hash($password, PASSWORD_BCRYPT);

    $execute= "INSERT INTO users(user_name, email, `password` ) VALUES ('$username','$email','$hashedPass')";

    $insertData = $conn->query($execute);
    
    if($insertData){
        session_start();
        $_SESSION['user_id'] =$id;
        $_SESSION['username'] =$username;
        $_SESSION['email'] = $email;
        header("Location: ../register?success=1");
        exit;
    }   
    else {
        header("Location: /PHP/public/register.php?error=Something went wrong");
    exit;
}

?>