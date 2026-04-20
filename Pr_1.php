<?php
echo "<h3>Задание 1</h3>";
$age = 45;
if ($age >= 18 && $age <= 35) {
    echo 'Счастливчик!';
} else if($age >= 1 && $age <= 17 ){
    echo 'Слишком молод';
} else {
    echo 'Не повезло';
}

echo "<h3>Задание 2</h3>";
for ($i=0;$i<=100;++$i){
if ($i % 2 == 0 && $i % 5 == 0) {
    echo $i . "<br>";
} 
}

echo "<h3>Задание 3</h3>";
$data = [
    "Name" => "Егор",
    "Address" => "Санкт-Петербург",
    "Phone" => "+7-921-577-66-09",
    "Mail" => "Egorik@gmail.com"
];
foreach ($data as $key => $value) {
    echo "Элемент в " . $key . " имеет значение " . $value . "<br>";
}
?>