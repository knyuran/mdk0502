<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практическая работа №5 Строки</title>
            <style>
        html {
            filter: invert(1);
            background-color: #ffffff;
        }
    </style>
</head>
<body>

<h1>Строковые функции</h1>

<h2><br>Задание 1.</h2>
<p><br> Дана строка символов, среди которых есть одна открывающаяся <br>
и одна закрывающаяся скобка. Вывести на экран все символы,<br>
расположенные внутри этих скобок.  </p>
<h3><br>Ответ: <br></h3>

<?php



?>

<h2><br>Задание 2.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>

<h2><br>Задание 3.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>

<h2><br>Задание 4.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>

<h2><br>Задание 5.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>

<h2><br>Задание 6.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>

<h2><br>Задание 7.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>

<h2><br>Задание 8.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php

$str8 = "Hello (target text) world";
echo "Исходная строка: $str8 <br>";
// вырезать (отсюда, сначала, до(индекс '(')) .соединить. вырезать (отсюда, от '(', до конца)))
echo "Итог: " . substr($str8, 0,(strpos($str8, '(' ) - 1)) . substr($str8, ((strpos($str8, ')') +1)));

?>

<h2><br>Задание 9.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>

</body>
</html>