<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $var1=23;
    $var2=465;
    //operators in php
    //Arithmetic operators
    echo"<h5> Arithmetic operator</h5>";
    echo"The value of addition of 2 variable is:";
    echo $var1+$var2;
    echo"<br>";
    echo"The value of subtraction of 2 variable is:";
    echo $var1-$var2;
    echo"<br>";
    echo"The value of division of 2 variable is:";
    echo $var1/$var2;
    echo"<br>";
    echo"The value of multiplication of 2 variable is:";
    echo $var1*$var2;
    echo"<br>";
    //Assignmegnt Operator
    echo"<h5> Assignmegnt operator</h5>";
      $newvar=$var1;
      echo "The value of new variable is:";
      echo $newvar;
      echo"<br>";
      $newvar1=$var1;
      $newvar1 +=1;
      echo "The value of new variable is:";
      echo $newvar1;
      echo"<br>";
       $newvar2=$var1;
      $newvar2 -=1;
      echo "The value of new variable is:";
      echo $newvar2;
      echo"<br>";
       $newvar3=$var1;
      $newvar3 *=2;
      echo "The value of new variable is:";
      echo $newvar3;
      echo"<br>";
      $newvar4=$var1;
      $newvar4 /=2;
      echo "The value of new variable is:";
      echo $newvar4;
      echo"<br>";
    //Comparision operator
    echo"<h5> Comparision operator</h5>";
    echo "The value of 1==4";
    echo var_dump(1==4);
    echo "<br>";
     echo "The value of 1!=4";
    echo var_dump(1!=4);
    echo "<br>";
     echo "The value of 1>=4";
    echo var_dump(1>=4);
    echo "<br>";
     echo "The value of 1<=4";
    echo var_dump(1<=4);
    echo "<br>";
    //Incremnt /Decrement operator
    echo"<h5> Incremnt /Decrement operator</h5>";
    echo "Orignal value of variable<br>";
    echo $var1;
     echo "<br>";
    
     echo "New value of variable for var1++<br>";
     echo $var1++;
     echo "<br>";
    echo $var1;
     echo "<br>";

     echo "Orignal value of variable<br>";
    echo $var1;
     echo "<br>";
   
     echo "New value of variable for var1--<br>";
     echo $var1--;
     echo "<br>";
     echo $var1;
     echo "<br>";

        echo "Orignal value of variable<br>";
    echo $var1;
     echo "<br>";
     echo "New value of variable for ++var1<br>";
    echo ++$var1;
     echo "<br>";

          echo "Orignal value of variable<br>";
    echo $var1;
     echo "<br>";
     echo "New value of variable for --var1<br>";
    echo --$var1;
     echo "<br>";
   
    //Logical Operator
    echo"<h5>Logical operator</h5>";
    $myvar= (false and true);
    echo var_dump($myvar);
    echo "<br>";
    $myvar= (false or true);
    echo var_dump($myvar);
    echo "<br>";
    $myvar= (true xor true);
    echo var_dump($myvar);
    echo "<br>";
    ?>
</body>
</html>