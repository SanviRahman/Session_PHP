<?php
session_start();
$_SESSION["favcolor"] = "Blue";
$_SESSION["favanimal"] = "Tiger";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    echo "Favourite color is :" . $_SESSION["favcolor"] . "<br>";
    echo "Favourite Animal is :" . $_SESSION["favanimal"] . "<br>";
    ?>
</body>

</html>