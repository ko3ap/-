<?php

$login = "petrov";

$arr = ["!", "#", "$", "%"];

$pass = mb_strtoupper(mb_substr($login, 0, 3));
$pass = $pass . rand(100, 999);
$pass = $pass . $arr[rand(0, count($arr) - 1)];

echo "Пароль: $pass<br>";
echo "Длина пароля: " . mb_strlen($pass) . "<br>";

if (mb_strlen($pass) < 8) {
    $pass = $pass . str_repeat("!", 8 - mb_strlen($pass));
}

echo "Итоговый пароль: $pass<br>";

$masked = mb_substr($pass, 0, 2) . str_repeat("*", mb_strlen($pass) - 2);

echo "Замаскированный пароль: $masked<br><br>";



$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$names = [];
$prices = [];

foreach (explode(",", $data) as $item) {
    $parts = explode(":", trim($item));

    $names[] = $parts[0];
    $prices[] = (int) $parts[1];
}

function formatPrice($p)
{
    return $p . " руб.";
}

echo "Список покупок: " . implode(", ", $names) . "<br>";
echo "Общая сумма: " . formatPrice(array_sum($prices)) . "<br>";
echo "Самая высокая цена: " . formatPrice(max($prices)) . "<br>";
echo "Самая низкая цена: " . formatPrice(min($prices)) . "<br>";
echo "Средняя цена: " . formatPrice(round(array_sum($prices) / count($prices))) . "<br>";

sort($names);

echo "Товары по алфавиту: " . implode(", ", $names) . "<br>";
?>