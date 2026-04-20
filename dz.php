<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "Задание 1 

";
       $index = 10;
$index1 = 'Егор';
$index2 = true;
$index3 = 2.4;
$index4 = [1, 2, 3];

echo gettype($index) . '
';
echo gettype($index1) . "
";
echo gettype($index2) . "
";
echo gettype($index3) . "
";
echo gettype($index4) . "
";
    echo "
 Задание 2 
";
$index = 10;
$index1 = 5;
$sum = $index + $index1;
echo $sum;


    echo "

 Задание 3 
";
$index = 'Егор';
$index1 = 'Романов';
$sum = $index . ' ' . $index1;
echo $sum;
    echo "
 
 Задание 4 
";
$index = '10';
$index1 = '5';
echo ($index<$index1)? $index1:$index;
    ?>
</body>
</html>