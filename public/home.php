<?php 
    // session_start();
    // if(!isset($_SESSION['username'])){
    //     header("Location: /PHP/login");
    //     exit;
    // }
    include __DIR__ . '/../controllers/sessionCheck.php';

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="" />
  </head>
  <body>
    <form action="../../PHP/controllers/logOutController.php" method="POST">
      
    <button type="submit">Logout</button>
    </form>
    <form action="../../PHP/controllers/displayDataController.php" method= "POST">
    <!-- <form action="../../PHP/controllers/dataController.php" method= "POST"> -->

      <input type="text" name = "name"/>
      <input type="text" name = "role"/>
      <input type="text" name = "exp"/>

      <button type = "submit">submit</button>
    </form>
    <form action="/PHP/update" method = "POST">
      <button type = "submit">Update</button>
    </form>
    <h2>HELLO HOME</h2>
    <img src="../" alt="" />
  </body>
</html>
