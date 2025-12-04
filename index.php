<?php

$page = isset($_GET['url']) ? $_GET['url'] : 'home';

$file = "public/" . $page . ".php";



if (file_exists($file)) {
    include $file;
} else {
    include "public/404.php";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>hllo</h2>
</body>

</html>