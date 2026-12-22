<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7 ПРАКТИЧЕСКАЯ</title>
    <link rel="stylesheet" href="css/ex1.css">
            <style>
        html {
            background-color: #e7e7e7;
        }
    </style>
</head>
<body>

<h1>МАГАЗИН ИГРУШЕК</h1>

<h2><br>Задание 1.</h2>
<p>Выполнено, массив создан.</p>
<?php
// Construction Set Construction Set Construction Set Construction Set Construction Set Construction Set 
$products = [
    [
        'name' => 'Space Station Construction Set',
        'category' => 'Construction Sets',
        'price' => 2499,
        'brand' => 'BrickMaster',
        'imageUrl' => 'img/Space Station.jpg',
        'stock' => false,
        'offer' => '15% Discount'
    ],
    [
        'name' => 'Magnetic Tiles Rainbow',
        'category' => 'Construction Sets',
        'price' => 3299,
        'brand' => 'Magform',
        'imageUrl' => 'img/Magnetic Tiles Rainbow.jpg',
        'stock' => true,
        'offer' => ''
    ],
    [
        'name' => 'Wooden City Blocks 50 pcs',
        'category' => 'Construction Sets',
        'price' => 1359,
        'brand' => 'EcoWood',
        'imageUrl' => 'img/Wooden City.jpg',
        'stock' => true,
        'offer' => ''
    ],
// Plush Toys Plush Toys Plush Toys Plush Toys Plush Toys Plush Toys Plush Toys Plush Toys Plush Toys Plush Toys 
    [
        'name' => 'Plush Teddy Bear',
        'category' => 'Plush Toys',
        'price' => 1119,
        'brand' => 'PlushLife',
        'imageUrl' => 'img/Plush Teddy Bear.jpg',
        'stock' => true,
        'offer' => ''
    ],
    [
        'name' => 'Long Cat Plush Pillow',
        'category' => 'Plush Toys',
        'price' => 899,
        'brand' => 'SoftPaws',
        'imageUrl' => 'img/Long Cat Plush Pillow.jpg',
        'stock' => true,
        'offer' => ''
    ],
    // Board GamesBoard GamesBoard GamesBoard GamesBoard GamesBoard GamesBoard GamesBoard GamesBoard GamesBoard Games
    [
        'name' => 'Wooden Tower game',
        'category' => 'Board Games',
        'price' => 659,
        'brand' => 'HobbyWorld',
        'imageUrl' => 'img/Wooden Tower game.jpg',
        'stock' => false,
        'offer' => ''
    ],
    [
        'name' => 'Classic Card Game',
        'category' => 'Board Games',
        'price' => 499,
        'brand' => 'Mattel',
        'imageUrl' => 'img/Classic Card Game.jpg',
        'stock' => true,
        'offer' => 'Free Shipping'
    ],
    [
        'name' => 'Kids Animal Lotto',
        'category' => 'Board Games',
        'price' => 549,
        'brand' => 'StepPuzzle',
        'imageUrl' => 'img/Kids Animal Lotto.jpg',
        'stock' => true,
        'offer' => '20% Discount'
    ],
    // RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys RC Toys 
    [
        'name' => 'Remote Control Racing Car',
        'category' => 'RC Toys',
        'price' => 2899,
        'brand' => 'SpeedRC',
        'imageUrl' => 'img/Remote Control Racing Car.jpg',
        'stock' => true,
        'offer' => 'Free Gift'
    ],
    [
        'name' => 'Mini Beginner Drone',
        'category' => 'RC Toys',
        'price' => 4199,
        'brand' => 'FlyTech',
        'imageUrl' => 'img/Mini Beginner Drone.jpg',
        'stock' => false,
        'offer' => ''
    ],

];

?>

<h2><br>Задание 2.</h2>


<?php

foreach ($products as $product) {
        echo "<p>{$product['name']} - {$product['category']} - {$product['brand']} - {$product['price']} руб.</p>";
}

?>

<h2><br>Задание 3.</h2>


<?php

echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr>";
echo "<td style='padding: 5px 10px;'> Наименование </td>";
echo "<td style='padding: 5px 10px;'> Категория </td>";
echo "<td style='padding: 5px 10px;'> Бренд </td>";
echo "<td style='padding: 5px 10px;'> Цена </td>";

foreach ($products as $product) {
    echo "<tr>";
    echo "<td style='padding: 5px 10px;'> {$product['name']} </td>";
    echo "<td style='padding: 5px 10px;'> {$product['category']} </td>";
    echo "<td style='padding: 5px 10px;'> {$product['brand']} </td>";
    echo "<td style='padding: 5px 10px;'> {$product['price']} руб. </td>";
    echo "</tr>";
}
echo "</table>"


?>

<h2><br>Задание 4.</h2>

<form method="GET">
<label for="selected_category"> Выберите нужную категорию товара </label>
    <select name="selected_category" id="selected_category">
        <option value="Construction Sets"> Конструкторы </option>
        <option value="Plush Toys"> Мягкие игрушки </option>
        <option value="Board Games"> Настольные игры </option>
        <option value="RC Toys"> Игрушки на радиоуправлении </option>
    </select>
<button type="submit">Отправить</button>
</form>

<?php
if (isset($_GET['selected_category'])) {

        $selected_category = $_GET['selected_category'];
            foreach ($products as $product) {
                if ($product['category'] === $selected_category) {
        echo "<p>{$product['name']} - {$product['category']} - {$product['brand']} - {$product['price']} руб.</p>";
        }
    }
}


?>

<h2><br>Задание 5.</h2>

<form method="GET">
    <label for="search_query"> Найти товар по названию:</label>
    <input type="text" name="search_query" id="search_query" placeholder="Например, Teddy Bear">
    <button type="submit"> Найти </button>
</form>

<?php



?>

<h2><br>Задание 6.</h2>


<?php



?>

<h2><br>Задание 7.</h2>

<?php



?>

<h2><br>Задание 8.</h2>

<?php



?>

</body>
</html>