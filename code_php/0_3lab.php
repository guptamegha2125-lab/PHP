<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    /*Write a program to print
Factorial of any number*/

$num = 10;   // Use small number, 43 is too large
$res = 1;

for ($i = 1; $i <= $num; $i++) {
    $res = $res * $i;
}

echo "The factorial of $num is : $res";


    ?>
</body>
</html>