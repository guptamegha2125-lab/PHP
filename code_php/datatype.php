<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    define('PI',3.14);
    echo "Data Types <br>";
     $var="This is a string";
     echo"<br>";
     echo var_dump($var);
     echo"<br>";
     $var=67;
     echo var_dump($var);
     echo"<br>";
     $vars = "Hello World";
$new_var = "greeting"; 
echo $$new_var=$vars ; 
 echo"<br>";
$new_vars="new_var";
echo $$$new_vars;
 echo"<br>";

echo "$new_var";
 echo"<br>";

     echo PI;
    ?>
</body>
</html>