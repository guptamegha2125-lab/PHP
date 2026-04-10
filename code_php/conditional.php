<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditional statement</title>
</head>
<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }
    .container{
        max-width:80%;
        background-color:grey;
        margin:auto;

    }
</style>
<body>
    <div class="container">
    <?php
       echo "<h1>This is a container</h1>";
       echo" </div>";
       $num=10;
       $num1=20;
       if($num>$num1)
        {
            echo"$num is greater is greater then $num1";
        }
        else
            {
                Echo"$num1 is greater than $num";
            }
            
       
    ?>
    </div>
</body>
</html>