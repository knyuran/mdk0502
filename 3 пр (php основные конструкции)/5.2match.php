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

<h1>MATCH</h1>

<h2><br>Задание 1.</h2>
<p><br> Для каждой введенной цифры (0 — 9) вывести соответствующее ей название на английском языке (0 — zero, 1 — one, 2 — two,... ). </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
    <label>
        Введите цифру (0–9): 
        <input type="number" name="digit" min="0" max="9" required>
    </label>
    <button type="submit" name="submit_task1">enter</button>
</form>


<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_task1'])) {

    $number1 = (int)$_POST['digit'];

$result1 = match ($number1) {
    0 => 'zero',
    1 => 'one',
    2 => 'two',
    3 => 'three',
    4 => 'four',
    5 => 'five',
    6 => 'six',
    7 => 'seven',
    8 => 'eight',
    9 => 'nine',

    default => "ты как это ввел?",
};
echo $result1;
}

?>

<h2><br>Задание 2.</h2>
<p><br> Написать программу, которая по введенному числу от 1 до 12 (номеру месяца) выдает все приходящиеся на этот месяц праздничные дни <br>
(например, если введено число 1, то должно получиться 1 января — Новый год, 7 января — Рождество </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
    <label for="digit">Введите цифру (1-12):</label>
    <input type="number" id="digit" name="digit" min="1" max="12" required>
    <button type="submit" name="submit_task2">enter</button>
</form>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_task2'])) {
    $number2 = (int)$_POST['digit'];

    $result2 = match ($number2) {
        1 => "1–6 и 8 января – Новогодние каникулы, 7 января – Рождество Христово",
        2 => "23 февраля – День защитника Отечества",
        3 => "8 марта – Международный Женский день",
        4, 7, 8, 9, 10, 12 => "Официальных праздников нет",
        5 => "1 мая – Праздник Весны и Труда, 9 мая – День Победы",
        6 => "12 июня – День России",
        11 => "4 ноября – День народного единства",

        default => "как ты это ввел?",
    };
        echo $result2;
}

?>

<h2><br>Задание 3.</h2>
<p><br> Написать программу, позволяющую по последней цифре числа определить последнюю цифру его квадрата. </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
    <label for="digit">Введите число: (1-200)</label>
    <input type="number" id="digit" name="digit" min="1" max="200" required>
    <button type="submit" name='submit_task3'>enter</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_task3'])) {
    $number3 = (int)$_POST['digit'];
    $last_num = $number3 % 10;

$result3 = match ($last_num) {
    1, 9 => "Последняя цифра квадрата числа $number3: 1",
    2, 8 => "Последняя цифра квадрата числа $number3: 4",
    3, 7 => "Последняя цифра квадрата числа $number3: 9",
    4, 6 => "Последняя цифра квадрата числа $number3: 6",
    0 => "Последняя цифра квадрата числа $number3: 0",
    5 => "Последняя цифра квадрата числа $number3: 5",

    default => "что?",
};

        echo $result3;

}
?>

<h2><br>Задание 4.</h2>
<p><br> Для целого числа к от 1 до 99 напечатать фразу «Мне к лет»,учитывая при этом, что при некоторых <br>
значениях к слово «лет» надо заменить на слово «год» или «года». Например, 11 лет, 22 года, 51 год. </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
    <label for="digit">Введите число: (1-122)</label>
    <input type="number" id="digit" name="digit" min="1" max="122" required>
    <button type="submit" name='k'>enter</button>
</form>

<?php

if (isset($_POST['k'])) {
    $k = (int)$_POST['digit'];

    $result4 = match ($k % 100) {
        11, 12, 13, 14 => "Мне $k лет.",
        default => match ($k % 10) {
            1 => "Мне $k год.",
            2, 3, 4 => "Мне $k года.",
            default => "Мне $k лет.",
        },
    };

echo $result4;

}

?>

<h2><br>Задание 5.</h2>
<p><br> Написать программу, которая бы по введенному номеру единицы измерения (1 — килограмм, 2 — миллиграмм, <br>
3 — грамм, 4 — тонна, 5 — центнер) и массе М выдавала бы соответствующее значение массы в килограммах. <br>
Сделайте так, чтобы все данные вводились из форм. *чекбокс с единицами измерения </p>
<h3><br>Ответ: <br></h3>

<form method="POST">
    <label for="digit">Введите число: (1-100000)</label>
    <input type="number" id="digit" name="mass" min="1" max="100000" required>
    <input type="checkbox" name="unit[]" value="1"> Килограмм
    <input type="checkbox" name="unit[]" value="2"> Миллиграмм
    <input type="checkbox" name="unit[]" value="3"> Грамм
    <input type="checkbox" name="unit[]" value="4"> Тонна
    <input type="checkbox" name="unit[]" value="5"> Центнер
    <button type="submit" name='submit_task5'>enter</button>
</form>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_task5'])) {

$mass = (int)$_POST['mass'];  

if (isset($_POST['unit'])) {
    if (count($_POST['unit']) === 1) {

    $selected_unit = (int)$_POST['unit'][0];
    $result_kg1 = $mass / 1000000;
    $result_kg2 = $mass / 1000;
    $result_kg3 = $mass * 1000;
    $result_kg4 = $mass * 100;

$result5 = match ($selected_unit) {
    1 => "$mass кг.  = $mass кг.",
    2 => "$mass мг. = $result_kg1 кг.",
    3 => "$mass гр. = $result_kg2 кг.",
    4 => "$mass т. = $result_kg3 кг.",
    5 => "$mass ц. = $result_kg4 кг.",

    default => "Ты как это сделал?",
};

echo $result5;

}
} else {
    echo "Пожалуйста, выберите строго ОДНУ единицу измерения.";
}
} else {
    echo "Вы не выбрали единицу измерения!";
}


?>

</body>
</html>