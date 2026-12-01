<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>СТРОКИ</title>
        <style>
        html {
            filter: invert(1);
            background-color: #d7d7d7;
        }
    </style>
</head>
<body>

<h1>ПРР СТРОКИ</h1>

<h2><br>Задание 1.</h2>
<p><br> Дана строка символов, среди которых есть одна открывающаяся <br>
и одна закрывающаяся скобка. Вывести на экран все символы,<br>
расположенные внутри этих скобок. <br>
 </p>
<h3><br>Ответ: <br></h3>

<?php

$index1_1 = "";
$index1_2 = "";
$strnew1 = "";
$letter = "";



$str1 = "d9l(qw22ea7sd)js27fg";
$len1 = strlen($str1);

// ищем где первая скобка
for ($i=0; $i < $len1; $i++) { 
    if (($str1[$i] === '(')) {
        $index1_1 = "$i";
}
}
// ищем где вторая
for ($i=0; $i < $len1; $i++) { 
    if (($str1[$i] === ')')) {
        $index1_2 = "$i";
}
}

echo "в строке в скобках написано ";

for ($i = ($index1_1 + 1);$i < $index1_2; $i++) { 
    echo "$str1[$i]";
}



?>

<h2><br>Задание 2.</h2>
<p><br> Дана строка, заканчивающаяся точкой. Подсчитать, сколько<br>
слов в строке.<br> </p>
<h3><br>Ответ: <br></h3>

<?php

$str2 = "run jump read write code build create search find learn think speak work play travel.";
$counter2 = 0;
$len2 = strlen($str2);

for ($i=0; $i < $len2; $i++) { 
    if (($str2[$i] === " ") || ($str2[$i] === ".")) {
        $counter2 += 1;
    }
}

echo "$str2 <br> в данной строке $counter2 слов";

?>

<h2><br>Задание 3.</h2>
<p><br> Дана строка. Найти в ней те слова, которые начинаются и<br>
оканчиваются одной и той же буквой. Вывести эти слова на экран.<br> </p>
<h3><br>Ответ: <br></h3>

<?php

$str3 = "anna went to civic center to see a radar level and kayak today";
$len3 = strlen($str3);
$word3 = "";

for ($i=0; $i < $len3; $i++) { 
    if (($str3[$i] != " ") && ($str3[$i] != ".")){
    $word3 .= $str3[$i];
    } else {
        if (($word3 != "") && ($word3[0] === $word3[strlen($word3) - 1])) {
            echo "$word3 ";
        }
        $word3 = "";
    }
}

?>

<h2><br>Задание 4.</h2>
<p><br> Дана строка. Подсчитать, сколько различных символов встречается в ней. <br>
Вывести их на экран.<br> </p>
<h3><br>Ответ: <br></h3>

<?php
$str4 = "Learning Python programming in 2026 is a great way to solve complex problems and build useful apps!";

$len4 = strlen($str4);
$unique = []; 
$count = 0;        

for ($i = 0; $i < $len4; $i++) {
    $current = $str4[$i];
    $isFound = false;

    for ($j = 0; $j < $count; $j++) {
        if ($unique[$j] === $current) {
            $isFound = true;
            break; 
        }
    }

    if (!$isFound) {
        $unique[$count] = $current;
        $count++;
    }
}

echo "Количество различных символов: " . $count . "<br>";

echo "Уникальные символы: ";
for ($i = 0; $i < $count; $i++) {
    echo $unique[$i];
    if ($i < $count - 1) {
        echo "|";
    }
}

?>

<h2><br>Задание 5.</h2>
<p><br> Дана строка. Подсчитать, сколько в ней букв r, k, t. <br> </p>
<h3><br>Ответ: <br></h3>

<?php

$str5 = "Learning Python programming in 2026 is a great way to solve complex problems and build useful apps!";
$len5 = strlen($str5);
$countR = 0;
$countK = 0;
$countT = 0;

for ($i = 0; $i < $len5; $i++) {
    $char = $str5[$i];

    if ($char === 'r' || $char === 'R') {
        $countR++;
    } elseif ($char === 'k' || $char === 'K') {
        $countK++;
    } elseif ($char === 't' || $char === 'T') {
        $countT++;
    }
}

echo "Строка: ";
for ($i = 0; $i < $len5; $i++) {
    echo $str5[$i];
}

echo "<br><br>";

echo "Количество букв r: " . $countR . "<br>";
echo "Количество букв k: " . $countK . "<br>";
echo "Количество букв t: " . $countT . "<br>";

?>


<h2><br>Задание 6.</h2>
<p><br> Дана строка. Сделайте функцию, которая принимает параметром эту строку и <br>
возвращает новую строку, в которой удалены лишние пробелы из исходной <br>
строки если они есть. (пробелы в начале и конце строки, а также <br>
повторяющиеся пробелы внутри).<br> </p>
<h3><br>Ответ: <br></h3>

<?php

$str6 = "  Learning Python    programming   in 2026 is a great   way to solve complex   problems and build useful apps !  ";

function cleanSpaces6($str6) {
    $len6 = strlen($str6);
    $newstr6 = "";

    $start6 = 0;
    while ($start6 < $len6 && $str6[$start6] === " ") {
        $start6++;
    }

    $end6 = $len6 - 1;
    while ($end6 >= 0 && $str6[$end6] === " ") {
        $end6--;
    }

    for ($i = $start6; $i <= $end6; $i++) {
        if ($str6[$i] !== " " || $str6[$i - 1] !== " ") {
            $newstr6 .= $str6[$i];
        }
    }

    return $newstr6;
}

$newstr6 = cleanSpaces6($str6);
$len6 = strlen($newstr6);

echo "Результат: " . $newstr6 . "<br>";
echo "Длина: " . $len6;

?>


<h2><br>Задание 7.</h2>
<p><br> Дана строка, содержащая текст. Найти длину самого короткого слова и самого длинного слова.<br> </p>
<h3><br>Ответ: <br></h3>

<?php

$str7 = "anna went to civic center to see a radar level and kayak today";
$len7 = strlen($str7);
$word7 = "";

$minLen = null; 
$maxLen = 0;    

for ($i = 0; $i <= $len7; $i++) {

    if (($i < $len7) && ($str7[$i] != " ") && ($str7[$i] != ".")) {
        $word7 .= $str7[$i];
    } else {
        $currentLen = strlen($word7);
        if ($currentLen > 0) {
            if ($minLen === null || $currentLen < $minLen) {
                $minLen = $currentLen;
            }
            if ($currentLen > $maxLen) {
                $maxLen = $currentLen;
            }
            $word7 = "";
        }
    }
}

echo "Самое короткое слово: " . $minLen . "<br>";
echo "Самое длинное слово: " . $maxLen;

?>

<h2><br>Задание 8.</h2>
<p><br> Дана строка. Подсчитать самую длинную последовательность подряд идущих букв а.<br> </p>
<h3><br>Ответ: <br></h3>

<?php

$counter8 = 1;
$max8 = 1;
$str8 = "Hey, whaaaat a faaantastic daaaaay to staart something new and aamazing!";
$len8 = strlen($str8);

for ($i=0; $i < ($len8 - 1); $i++) { 
    $ind8_1 = $str8[$i];
    $ind8_2 = $str8[$i+1];
    if (($ind8_1 === $ind8_2) && ($ind8_1 === "a")) {
        $counter8 += 1;
        if ($counter8 > $max8) {
            $max8 = $counter8;
        }
    } else {
        $counter8 = 1;
    }   
}

echo 'Максимум в строке было ' . $max8 . ' "a" подряд';

?>

<h2><br>Задание 9.</h2>
<p><br> Удалить часть символьной строки, заключенной в скобки (вместе со скобками).<br> </p>
<h3><br>Ответ: <br></h3>

<?php

$index1_1 = "";
$index1_2 = "";
$strnew1 = "";
$letter = "";



$str1 = "dl(qweasd)jsfg";
$len1 = strlen($str1);

// ищем где первая скобка
for ($i=0; $i < $len1; $i++) { 
    if (($str1[$i] === '(')) {
        $index1_1 = "$i";
}
}
// ищем где вторая
for ($i=0; $i < $len1; $i++) { 
    if (($str1[$i] === ')')) {
        $index1_2 = "$i";
}
}

echo "в строке в скобках написано ";

for ($i = 0;$i < $index1_1; $i++) { 
    echo "$str1[$i]";
}
for ($i = ($index1_2 + 1);$i < $len1; $i++) { 
    echo "$str1[$i]";
}

?>


<h2><br>Задание 10.</h2>
<p><br> Вводите строки из форм. Сделайте функции для всех заданий. </p>
<h3><br>Ответ: <br></h3>

<?php



?>

</body>
</html>