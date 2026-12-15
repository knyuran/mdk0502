<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>6 FUNCTIONS</title>
            <style>
        html {
            filter: invert(1);
            background-color: #e7e7e7;
        }
    </style>
</head>
<body>

<h1>ANONIM FUNCTIONS</h1>

<h2><br>Задание 1.</h2>
<p><br> дан массив натуральных чисел. создать массив из четных чисел этой <br>
последовательности. вывести массив на экран. если таких чисел нет то сообщение об этом факте. </p>
<h3><br>Ответ: <br></h3>

<?php

$numbers1 = [3, 75, 2, 56, 2, 33, 6, 3, 48, 84, 8, 0, 4, 65, 6, 2, 43, 5, 7];

$result1 = array_filter($numbers1, function($numbers1) {
    return $numbers1 % 2 === 0;
});

foreach ($result1 as $key => $value) {
    echo $value . ', ';
}

?>

<h2><br>Задание 2.</h2>
<p><br> дан массив натуральных чисел. вывести массик кубов этих чисел. </p>
<h3><br>Ответ: <br></h3>

<?php

$numbers2 = [3, 2, 2, 6, 3, 8, 0, 4, 6, 2, 5, 7];

$result2 = array_map(function($numbers2){
    return $numbers2 ** 3 ;
}, $numbers2);

foreach ($result2 as $key => $value) {
    echo $value . ', ';
}

?>

<h2><br>Задание 3.</h2>
<p><br> дан массив чисел найти его средние геометрическое и арифметическое </p>
<h3><br>Ответ: <br></h3>

<?php

$numbers3 = [3, 2, 2, 6, 3, 8, 4, 6, 2, 5, 7];
$countnum3 = count($numbers3);

$resultGeometry3 = array_reduce($numbers3, function($numbers3, $a) {
    return $a * $numbers3;
}, 1);
$resultg3 = $resultGeometry3 ** (1/$countnum3);

$resultArifm3 = array_reduce($numbers3, function($numbers3, $a) use ($countnum3) {
    return ($a + $numbers3);
});
$resulta3 = $resultArifm3 / $countnum3;

echo 'среднее геометрическое:' . $resultg3 . '<br>' .
'среднее арифметическое:' . $resulta3;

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



?>

<h2><br>Задание 9.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>

<h2><br>Задание 10.</h2>
<p><br> Условие </p>
<h3><br>Ответ: <br></h3>

<?php



?>




    
</body>
</html>