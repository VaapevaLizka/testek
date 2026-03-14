<?php

$users = [
    ["name" => "Ivan", "age" => 25],
    ["name" => "Petr", "age" => 17],
    ["name" => "Olga", "age" => 30]
];

$totalAge = 0;
foreach ($users as $user) {
    $totalAge += $user["age"];
}
$averageAge = $totalAge / count($users);
echo "Средний возраст: " . $averageAge . "\n";

$matrix = [
    [3, 7, 2],
    [8, 1, 5],
    [4, 9, 6]
];

$max = $matrix[0][0];
foreach ($matrix as $row) {
    foreach ($row as $val) {
        if ($val > $max) {
            $max = $val;
        }
    }
}
echo "Максимальный элемент: " . $max . "\n";

$arr = [1, 2, 3, 4, 5];
$last = array_pop($arr);
array_unshift($arr, $last);
echo "Массив после сдвига: " . implode(", ", $arr) . "\n";
