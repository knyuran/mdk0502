<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5 ПРАКТИЧЕСКАЯ</title>
            <style>
        html {
            filter: invert(1);
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h1>СТРОКОВЫЕ ФУНКЦИИ</h1>

<h2><br> Задание 1.</h2>
<p> <br> Дана строка символов, среди которых есть одна открывающаяся и одна закрывающаяся скобка. <br>
Вывести на экран все символы, расположенные внутри этих скобок.  </p>
<h3><br> Ответ: <br></h3>

<?php

$str1 = 'd9l(qw22ea7sd)js27fg';

$start = strpos($str1, '(');
$end = strpos($str1, ')');

echo 'в строке в скобках написано ';

if ($start !== false && $end !== false && $end > $start) {
    // substr возырвщвет отдельной строкой выбранное
    echo substr($str1, $start + 1, $end - $start - 1);
}

?>

<h2><br>Задание 2.</h2>
<p><br> Дана строка, заканчивающаяся точкой. Подсчитать, сколько слов в строке. </p>
<h3><br>Ответ: <br></h3>

<?php

$str2 = "run jump read write code build create search find learn think speak work play travel.";

// убираем точку в конце и случайные пробелы по краям trim($строка, $символы)
$clean = trim($str2, " ."); 
// разбиваем строку по пробелам в массив explode($разделитель, $строка)
$words = explode(" ", $clean); 
// считаем элементы массива
$counter2 = count($words); 

echo "$str2 <br> в данной строке $counter2 слов";


?>

<h2><br>Задание 3.</h2>
<p><br> Дана строка. Найти в ней те слова, которые начинаются и оканчиваются одной и той же буквой. Вывести эти слова на экран. </p>
<h3><br>Ответ: <br></h3>

<?php

$str3 = "anna went to civic center to see a radar level and kayak today";
// explode уже был - создаем массив
$words = explode(" ", $str3);

foreach ($words as $word) {
    // убираем знаки препинания, если будут
    $word = trim($word, ".,;:!?");
    //  возвращаем слова с помощью substr
    if ($word !== "" && $word[0] === substr($word, -1)) {
        echo "$word ";
    }
}


?>

<h2><br>Задание 4.</h2>
<p><br> Дана строка. Подсчитать, сколько различных символов встречается в ней. Вывести их на экран. </p>
<h3><br>Ответ: <br></h3>

<?php

$str4 = "Learning Python programming in 2026 is a great way to solve complex problems and build useful apps!";

// Получаем строку из всех уникальных символов count_chars($строка, режим(0-4)) 
$unique = count_chars($str4, 3);
$count = strlen($unique);

echo "Различных символов ($count шт.): $unique";


?>

<h2><br>Задание 5.</h2>
<p><br> Дана строка. Подсчитать, сколько в ней букв r, k, t.  </p>
<h3><br>Ответ: <br></h3>

<?php

$str5 = "Learning Python programming in 2026 is a great way to solve complex problems and build useful apps!";

// приводим всё к нижнему регистру strtolower($строка) 
$lowerStr = strtolower($str5); 

// считаем символы в строке substr_count($строка, $подстрока)
$countR = substr_count($lowerStr, 'r');
$countK = substr_count($lowerStr, 'k');
$countT = substr_count($lowerStr, 't');

echo "Строка: $str5 <br><br>";
echo "Количество букв r: $countR <br>";
echo "Количество букв k: $countK <br>";
echo "Количество букв t: $countT <br>";

?>

<h2><br>Задание 6.</h2>
<p><br> Дана строка, содержащая текст. Найти длину самого короткого слова и самого длинного слова. </p>
<h3><br>Ответ: <br></h3>

<?php

$str7 = "anna went to civic center to see a radar level and kayak today";

// разбиваем очищенную строку на массив слов !!уже было
$words = explode(" ", trim($str7, " ."));
// превращаем массив слов в массив их длин
$lengths = array_map('strlen', $words);

// находим минимальную длину
$minLen = min($lengths);
// находим максимальную длину
$maxLen = max($lengths);

echo "Самое короткое слово: $minLen <br>";
echo "Самое длинное слово: $maxLen";


?>

<h2><br> Задание 7.</h2>
<p> <br> Дана строка. Подсчитать самую длинную последовательность подряд идущих букв а. </p>
<h3><br> Ответ: <br></h3>

<?php

$str8 = "Hey, whaaaat a faaantastic daaaaay to staart something new and aamazing!";

preg_match_all('/a+/', $str8, $matches);
$max8 = !empty($matches[0]) ? max(array_map('strlen', $matches[0])) : 0;

echo 'Максимум в строке было ' . $max8 . ' "a" подряд';

?>

<h2><br> Дополнительно:</h2>
<h2><br> Задание 8.</h2>
<p> <br> Удалить часть символьной строки, заключенной в скобки (вместе со скобками). </p>
<h3><br> Ответ: <br></h3>

<?php

$str1 = "dl(qweasd)jsfg";

$start = strpos($str1, '(');
$end = strpos($str1, ')');

if ($start !== false && $end !== false && $end > $start) {
    $str1 = substr_replace($str1, '', $start, $end - $start + 1);
}

echo "Результат: " . $str1;

?>

<h2><br> Задание 9.</h2>
<p> <br> Массив содержит некоторые буквы русского алфавита, расположенные в произвольном порядке. Написать программу, проверяющую, <br>
 можно ли из этих букв составить данное слово S. Каждая буква массива используется не более одного раза. </p>
<h3><br> Ответ: <br></h3>

<?php

$letters = ['о', 'к', 'т', 'с', 'к', 'о', 'л', 'р', 'у', 'н', 'е', 'е', 'ч'];
$word = "котеночек";

$wordChars = mb_str_split(mb_strtolower($word));
$canBuild = true;

foreach ($wordChars as $char) {
    $index = array_search($char, $letters);
    
    if ($index !== false) {
        // "вычёркиваем" использованную букву из массива
        unset($letters[$index]); 
    } else {
        $canBuild = false;
        break;
    }
}

echo $canBuild ? "Слово $word можно составить" : "Слово $word составить нельзя";

?>

</body>
</html>