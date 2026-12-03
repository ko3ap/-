<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$usd = ($rub / $usdRate) * 0.98;
$eur = ($rub / $eurRate) * 0.98;

echo "$rub руб. = " . round($usd, 2) . " долларов (с учётом комиссии)<br>";
echo "$rub руб. = " . round($eur, 2) . " евро (с учётом комиссии)<br>";

if ($usd < 100) {
    echo "Сумма слишком мала для обмена";
}

$count = 0;

for ($i = 1; $i <= 30; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "FizzBuzz";
        $count++;
    } elseif ($i % 3 == 0) {
        echo "Fizz";
        $count++;
    } elseif ($i % 5 == 0) {
        echo "Buzz";
    } else {
        echo $i;
    }

    if ($i % 2 == 0) {
        echo " (чётное)<br>";
    } else {
        echo " (нечётное)<br>";
    }
}

echo "Количество Fizz: $count";


?>