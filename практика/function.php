<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ФУНКЦИИ</title>
</head>
<body>
    
<h1>Стандартные функции для строк</h1>
<h2>Получение длины - strlen()</h2>

<?php

$str = 'HELLO WORLD!';
$strR = 'привет, мир';
echo "длина str " . strlen($str) . " символов<br>" ;
echo "длина strR " .  mb_strlen($strR) . " символов< br>" ;

?>

<h2>Поиск подстроки - strpos <h2>

$pos = strpos($str, world)


</body>
</html>