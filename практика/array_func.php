<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>functions for arrays</title>
</head>
<body>
    <h1>Функции для массивов</h1>

<h2> Слияние массивов -- array_merge()</h2>

<?php

$nums1 = [1, 2, 3, 4, 5];
$nums2 = [5, 4, 3, 2, 1];

$mergeNums = array_merge($nums1, $nums2);

var_dump ($nums1);
echo "<br><br>";
var_dump ($nums2);
echo "<br><br>";
var_dump ($mergeNums);

?>

<h2> замена ключей и значений местами -- array_flip() </h2>





<h2>поиск элементов -- array_search()</h2>

</body>
</html>