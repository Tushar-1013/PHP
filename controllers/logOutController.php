
<?php 
    
    session_start();
    // echo "<script>console.log('$_SESSION')</script>";
    if(isset($_SESSION['id'])){
        
        session_unset();
        session_destroy();
        setcookie(session_name(), "", time() - 3600, "/");
        header("Location: /PHP/login");
        exit;
    }
?>


