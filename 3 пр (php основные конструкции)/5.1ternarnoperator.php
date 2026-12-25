<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3 ПРАКТИЧЕСКАЯ</title>
            <style>
        html {
            filter: invert(1);
            background-color: #d7d7d7;
        }
    </style>
</head>
<body>

<h1>ТЕРНАРНЫЙ ОПЕРАТОР</h1>

<h2><br>Задание 1.</h2>
<p><br> Ввести с клавиатуры два числа a и b. Если a < b вывести на экран <br>
сумму a+b, иначе вывести на экран произведение a*b </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
    <label> Введите a <input type="number" name="a1" required> </label> <br>
    <label> Введите b <input type="number" name="b1" required> </label>
    <button type="submit">Отправить</button>
</form>

<?php
if (isset($_POST['a1'], $_POST['b1'])) {
    $a = (int)$_POST['a'];
    $b = (int)$_POST['b'];

$z = $a < $b ? $a + $b : $a * $b;
echo $z;

}

?>

<h2><br>Задание 2.</h2>
<p><br>  Дано число n. Выведите "чётное", если оно делится на 2 без остатка,<br> иначе — "нечётное".     </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
   <label> Введите n <input type="number" name="n2" required> </label>
    <button type="submit">Отправить</button>
</form>

<?php

$result2 = "";

if (isset($_POST['n2'])) {
    $n2 = (int)$_POST['n2'];

    $result2 = $n2 % 2
    ? "Число нечетное" 
    : "Число четное";

}

echo $result2;

?>

<h2><br>Задание 3.</h2>
<p><br> Дана сумма покупки sum. Если сумма больше 1000, скидка 10%, иначе — 5%.<br> Вычислите итоговую стоимость. </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
   <label> Введите сумму покупки <input type="number" name="sum3" required> </label>
    <button type="submit">Отправить</button>
</form>

<?php

$result3 = "";

if (isset($_POST['sum3'])) {
    $sum3 = (int)$_POST['sum3'];

    $result3 = $sum3 > 1000
    ? $sum3 * 0.90
    : $sum3 * 0.95
    ;
}

echo $result3;

?>

<h2><br>Задание 4.</h2>
<p><br> Даны три стороны треугольника a, b, с (ввести с клавиатуры). <br>Вывести на экран сообщение о том, существует ли такой треугольник. </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
    <label> Введите 1 сторону <input type="number" name="side1_4" required> </label> <br>
    <label> Введите 2 сторону <input type="number" name="side2_4" required> </label> <br>
    <label> Введите 3 сторону <input type="number" name="side3_4" required> </label> 
    <button type="submit">Отправить</button>
</form>

<?php

$result4 = "";
$righttrText4 = "";


if (isset($_POST['side1_4'], $_POST['side2_4'], $_POST['side3_4'])) {
    $side1_4 = (int)$_POST['side1_4'];
    $side2_4 = (int)$_POST['side2_4'];
    $side3_4 = (int)$_POST['side3_4'];

    $realornotr4 = (($side1_4 + $side2_4 > $side3_4) && ($side1_4 + $side3_4 > $side2_4) && ($side2_4 + $side3_4 > $side1_4));

$result4 = $realornotr4
    ? "Да, такой треугольник может существовать. " . $righttrText4
    : "Нет, таких треугольников не бывает.<br>";

}

echo $result4;

?>

<h2><br>Задание 5.</h2>
<p><br> Напиши программу, которая будет определять возрастную группу котов по возрасту.<br>
Возраст записан в переменную age.<br>
Проверяй возраст и записывай возрастную группу в виде строки в переменную ageGroup.<br>
Если возраст до года включительно, то возрастная группа называется 'Котята'.<br>
Если возраст от года (не включая это значение) до трёх лет (включительно) — 'Молодые коты'.<br>
Если возраст от трёх лет (не включая это значение) до семи (включительно) — 'Коты средних лет'.<br>
А если возраст от семи лет (не включая это значение) и больше — 'Почтенные коты'.<br></p>
<h3><br>Ответ: <br></h3>

<form method="POST">
   <label> Сколько лет коту? <input type="number" name="age" required> </label>
    <button type="submit">Отправить</button>
</form>

<?php
if (isset($_POST['age'])) {
    $age = (int)$_POST['age'];
    $ageGroup = "";

    $ageGroup = ($age <= 1) ? 'Котята' :
            (($age <= 3) ? 'Молодые коты' :
            (($age <= 7) ? 'Коты средних лет' : 'Почтенные коты'));
echo "Если коту $age то он в группе $ageGroup.<br>";
}


//  if ($age <= 1) {
//     $ageGroupe = "Котенок";
//  } elseif ($age <= 3) {
//     $ageGroupe = "Молодой кот";
//  } elseif ($age <= 7) {
//     $ageGroupe = "Кот средних лет";
//  } else {
//     $ageGroupe = "Почтенный кот";
//  }
// echo "age = $age <br>ageGroupe = меняется по ходу ветвления<br><br>";


?>

<h2><br>Задание 6.</h2>
<p><br> Даны два угла треугольника (в градусах). <br>Определить, существует ли такой треугольник, и если да, то будет ли он прямоугольным. </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
    <label> Введите 1 угол <input type="number" name="angle1_6" required> </label> <br>
    <label> Введите 2 угол <input type="number" name="angle2_6" required> </label>
    <button type="submit">Отправить</button>
</form>

<?php

if (isset($_POST['angle1_6'], $_POST['angle2_6'])) {
    $angle1_6 = (int)$_POST['angle1_6'];
    $angle2_6 = (int)$_POST['angle2_6'];

$angle3_6 = 180 - ($angle1_6 + $angle2_6);
$SumAngles6 = $angle1_6 + $angle2_6 + $angle3_6;

$test6 = ($angle1_6 == 90) || ($angle2_6 == 90) || ($angle3_6 == 90);
$realornotr6 = (($SumAngles6 == 180) && ($angle1_6 > 0) && ($angle2_6 > 0) && ($angle3_6 > 0));

$righttrText6 = $test6
    ? "Также этот треугольник будет прямоугольным.<br>" 
    : "Но этот треугольник не прямоугольный.<br>";

$result6 = $realornotr6
    ? "Да, такой треугольник может существовать. " . $righttrText6 
    : "Нет, таких треугольников не бывает.<br>";

echo $result6;

}

?>

</body>
</html>