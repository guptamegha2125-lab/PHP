<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $name="Megha can do it any time";
    $sname="Gupta";
    echo "The length of"." my string is ".strlen($name);
    echo"<br>";
    echo str_word_count($name);
        echo"<br>";
    echo strrev($name);
     echo"<br>";
     echo strpos($name, "do");
     echo"<br>";
     echo str_replace("Megha","meghu",$name);
     echo"<br>";
     echo str_repeat($name,4);
     echo"<br>";
     echo"<pre>";
     echo rtrim("     i dont want to this anymore     ");
     echo ltrim("     i dont want to this anymore     ");
     echo"</pre>";
    ?>
</body>
</html>