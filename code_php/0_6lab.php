<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //Write a program to find HCF of two numbers
    $num=45;
    $num2=300;
    $a=$num2;
    $b=$num;

    while($b!=0)
        {
            $temp=$b;
            $b=$a%$b;
            $a=$temp;
        }
    echo"Hcf of $num,$num2:$a"
      
    ?>
</body>
</html>