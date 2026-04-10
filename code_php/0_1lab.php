<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Write a Program for finding
    //the biggest number in an
    //array without using any
    //array functions.
  

$arr = array(10, 45, 3, 89, 22, 5);

$biggest = $arr[0];

for ($i = 1; $i < count($arr); $i++) {
    if ($arr[$i] > $biggest) {
        $biggest = $arr[$i];
    }
}

echo "The biggest number in the array is: " . $biggest;


    ?>
</body>
</html>