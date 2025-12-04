<?php
    include __DIR__ . '/sessionCheck.php';
    include __DIR__ . '/../database/db.php';

    echo "<script>console.log('Data Controller Loaded');</script>";
    $user_id = $_SESSION['id'];
    $fname = $_POST['fname'] ?? '';
    $mname = $_POST['mname'] ?? '';
    $lname = $_POST['lname'] ?? '';

    $fullname = trim($fname . ' ' . $mname . ' ' . $lname);

    $address = $_POST['address'] ?? '';

    $gender = $_POST['gender'] ?? '';
    $email = $_POST['email'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $alt_mobile = $_POST['alt_mobile'] ?? '';

    $highest_qualification = $_POST['qualification'] ?? '';
    $experince = $_POST['exp'] ?? '';
    $role = $_POST['role'] ?? '';

    // $email = $_POST['email'] ?? '';
    $exp =$_POST['experience'] ?? '';

    if($fullname== '' || $role == '' || $exp == '' ||$address== '' || $gender== '' || $email== '' || $dob== '' || $mobile== '' || $highest_qualification== ''){
        exit;
    }

    $execute ="INSERT INTO job_applications(user_id, name, gender, applying_for , exp, dob)
            VALUES ('$user_id', '$fullname','$gender', '$role', '$exp', '$dob')";

    $execute2 ="INSERT INTO address(user_id, address)
            VALUES ('$user_id', '$address')";

    $SGPA = $_POST['sgpa'] ?? '';
    $CGPA = $_POST['cgpa'] ?? '';
    $SSC = $_POST['ssc'] ?? '';
    $HSC = $_POST['hsc'] ?? '';

    $execute3 ="INSERT INTO education_details(user_id, highest_qualification, SGPA, CGPA, SSC, HSC, resume)
            VALUES ('$user_id', '$highest_qualification','$SGPA', '$CGPA','$SSC','$HSC', 'null')";

    $insertData = $conn->query($execute);
    $insertData2 = $conn->query($execute2);
    $insertData3 = $conn->query($execute3);

    if($insertData && $insertData2 && $insertData3){    
        header("Location: ../formdata?success=1");
        // header("Location: /dashboard");
        exit;
    }
    else{
        echo "Something went wrong";
    }

?>