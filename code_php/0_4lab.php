<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
//Write a program in PHP to
//print Fibonacci series.
    $num=10;
    $result=feb($num);
     function feb($num)
     {
        if ($num == 0) return 0;   // base case
        if ($num == 1) return 1;   // base case

      $res=feb($num-1)+feb($num-2);
      return $res;
     }
     echo"The value of 10th febenaci value is : $result";
    ?>
</body>
</html>