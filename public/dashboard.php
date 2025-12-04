<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Your Applications</title>
  <link rel="stylesheet" href="/PHP/public/css/applications.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
  <?php include_once "C:/xampp/htdocs/PHP/controllers/displayDataController.php"; ?>
</head>

<body>
  <div class="container">
    <h2>Your Job Applications</h2>

    <?php
    foreach ($data as $data) {
      ?>
      <div class='card'>
        <div class='row'>
          <p><strong>Name:</strong><?php echo $data['name'] ?></p>
          <p>
            edit
            <strong>
              <a href='../../PHP/controllers/singleUpdate.php?id=<?php echo $data['id']; ?>'>
                <i class='fa fa-pencil-square-o' aria-hidden='true' style='position: relative; top: 1px'></i>
              </a>
            </strong>
            delete
            <strong>
              <a href='../../PHP/controllers/deleteController.php?id=<?php echo $data['id']; ?>'
                onclick="return confirm('Do you really want to delete this record?');">
                <i class='fa fa-trash' aria-hidden='true' style='position: relative; top: 1px'></i>
              </a></strong>
          </p>
        </div>
        <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
        <p><strong>Applied For:</strong><?php echo $data['applying_for']; ?></p>
        <p><strong>Applied at:</strong><?php echo $data['applied_at']; ?></p>
      </div>
      <?php
    }
    ?>
  </div>
</body>

</html>