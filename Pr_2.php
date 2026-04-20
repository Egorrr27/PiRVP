<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практические задания</title>
</head>
<body>
    <?php
        echo "Задание 1<br>";
        $str1 = 'php';
        $str1 = strtoupper($str1);
        echo "$str1<br><br>";
    ?>
    
    <?php
        echo "Задание 2<br>";
        $str2 = 'london';
        $str2 = ucfirst($str2);
        echo "$str2<br><br>";
    ?>
    
    <?php
        echo "Задание 3<br>";
        $str3 = 'London';
        $str3 = strtolower($str3);
        echo "$str3<br><br>";
    ?>
    
    <?php
        echo "Задание 4<br>";
        $str4 = 'html css php';
        $length4 = strlen($str4);
        echo "$length4<br><br>";
    ?>
    
    <?php
        echo "Задание 5<br>";
        $password = 'qwerty123';
        if (strlen($password) > 5 && strlen($password) < 10) {
            echo "Пароль подходит<br><br>";
        } else {
            echo "Нужно придумать другой пароль<br><br>";
        }
    ?>
    
    <?php
        echo "Задание 6<br>";
        $str6 = 'picture.jpg';
        if (substr($str6, -4) === '.png') {
            echo "да<br><br>";
        } else {
            echo "нет<br><br>";
        }
    ?>
    
    <?php
        echo "Задание 7<br>";
        $str7 = '15.04.2026';
        $str7 = str_replace('.', '-', $str7);
        echo "$str7<br><br>";
    ?>
    
    <?php
        echo "Задание 8<br>";
        $str8 = 'xyzxyz';
        $str8 = str_replace(['x', 'y', 'z'], [1, 2, 3], $str8);
        echo "$str8<br><br>";
    ?>
    
    <?php
        echo "Задание 9<br>";
        $str9 = '9a8b7c6d5e4f3g2h1i0';
        $str9 = preg_replace('/[0-9]/', '', $str9);
        echo "$str9<br><br>";
    ?>
    
    <?php
        echo "Задание 10<br>";
        $str10 = 'bbb aaa bbb';
        $pos10 = strpos($str10, 'b');
        echo "$pos10<br><br>";
    ?>
    
    <?php
        echo "Задание 11<br>";
        $str11 = 'bbb aaa bbb';
        $pos11 = strrpos($str11, 'b');
        echo "$pos11<br><br>";
    ?>
    
    <?php
        echo "Задание 12<br>";
        $str12 = "World";
        for ($i = 0; $i < strlen($str12); $i++) {
            echo $str12[$i] . "<br>";
        }
        echo "<br>";
    ?>
    
    <?php
        echo "Задание 13<br>";
        $str13 = "PHP is awesome";
        $reversed = "";
        for ($i = strlen($str13) - 1; $i >= 0; $i--) {
            $reversed .= $str13[$i];
        }
        echo "$reversed<br><br>";
    ?>
    
    <?php
        echo "Задание 14<br>";
        $str14 = "racecar";
        $isPalindrome = true;
        $length = strlen($str14);
        for ($i = 0; $i < $length / 2; $i++) {
            if ($str14[$i] !== $str14[$length - 1 - $i]) {
                $isPalindrome = false;
                break;
            }
        }
        echo $isPalindrome ? "является палиндромом" : "не является палиндромом";
        echo "<br><br>";
    ?>
    
    <?php
        echo "Задание 15<br>";
        $str15 = "My PHP Script 2026";
        $result15 = "";
        for ($i = 0; $i < strlen($str15); $i++) {
            if ($str15[$i] === " ") {
                $result15 .= "_";
            } else {
                $result15 .= $str15[$i];
            }
        }
        echo "$result15<br><br>";
    ?>
    
    <?php
        echo "Задание 16<br>";
        $str16 = "я учу PHP каждый день";
        $words = [];
        $word = "";
        
        for ($i = 0; $i < strlen($str16); $i++) {
            if ($str16[$i] === " ") {
                if ($word !== "") {
                    $words[] = $word;
                    $word = "";
                }
            } else {
                $word .= $str16[$i];
            }
        }
        if ($word !== "") {
            $words[] = $word;
        }
        
        for ($i = count($words) - 1; $i >= 0; $i--) {
            echo $words[$i];
            if ($i > 0) echo " ";
        }
        echo "<br><br>";
    ?>
</body>
</html>