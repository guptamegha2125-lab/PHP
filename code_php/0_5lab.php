<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //Write a program to find whether a number is Armstrong or not.
    $num=153;
   arm($num);
    function arm($num)
    {
        $num1=$num;
         $res=0;
        while($num1>0)
        {
        $rem=$num1%10;
        $res=$res+($rem**3);
         $num1 = intdiv($num1, 10); // FIX
        }
       if($res == $num)
        {
            echo"The number is an armstron number";
        }
        else
            {
                echo"The number is not an armstrong number";
            }
    }
    ?>
</body>
</html>