<?php
use UI\Size;

$rand_array = [[],[],[],[]];
$n = 4;
$cache = [0 => 0, 1 => 1];
function FillRand($rand_array,$n) 
{
    for ($i = 0; $i < count($rand_array); $i++) 
    {
        for ($j = 0; $j < $n; $j++) 
        {
            $rand_array[$i][$j] = rand(1, 11);
        }
    }
    return $rand_array;
}
function SummArray($rand_array, $n)
{
    $summ = 0;
    for ($i = 0; $i < count($rand_array); $i++) 
    {
        for ($j = 0; $j < $n; $j++) 
        {

            $summ += $rand_array[$i][$j];
        }
    }
    echo "Сумма всех элементов: " . $summ;
}
function ArithmeticMean($rand_array, $n)
{
    $mean = 0;
    for ($i = 0; $i < count($rand_array); $i++) {
        for ($j = 0; $j < $n; $j++) {

            $mean += $rand_array[$i][$j];
        }
    }
    echo "Среднее арифметическое: " . $mean / 16;
}
function MinMax($rand_array)
{
    $array = array_merge(...$rand_array);
    $min = min($array);
    $max = max($array);
    echo "Минимум: " . $min . "<br>";
    echo "Максимум: " . $max . "<br>";
}
function Sorter($rand_array, $n)
{
    for ($i = 0; $i < count($rand_array); $i++) 
    {
        sort($rand_array[$i]);
    }
    return $rand_array;
}
function Factorial($number)
{
   static $result = 1;
   static $counter = 2;
    if ($counter > $number)
    {
        echo "Факториал: " . $result . "<br>"; 
        return 0;
    }
    else 
    {
        $result *= $counter;
        $counter++;
        Factorial($number);
    }
}
function Power($number1, $number2)
{
   static $result = 1;
   static $counter = 0;
    if ($counter >= $number2)
    {
        echo "Возведение в степень: " . $result . "<br>"; 
        return 0;
    }
    else 
    {
        $result *= $number1;
        $counter++;
        Power($number1,$number2);
    }
}
function Fibonacci($n, &$cache = [])
{
    if ($n <= 1)
        return $n;
    if (!isset($cache[$n])) 
    {
        $cache[$n] = Fibonacci($n - 1, $cache) + Fibonacci($n - 2, $cache);
    }
    return $cache[$n];
}
?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title></title>
</head>
<body>
    <?php

    echo "Исходный массив: " . "<br>";
    $rand_array = FillRand($rand_array, $n);
    foreach($rand_array as $elem)
    {
        for ($j = 0; $j < $n; $j++)
        {
            echo $elem[$j] . ", ";
        }
        echo "<br>";
    }
    echo "<br>";

    SummArray($rand_array, $n);
    echo "<br>";

    ArithmeticMean($rand_array, $n);
    echo "<br>";

    MinMax($rand_array);
    echo "<br>";

    $rand_array = Sorter($rand_array, $n);
    echo "Сортированный по-строчно массив: " . "<br>";
    foreach ($rand_array as $elem) 
    {
        for ($j = 0; $j < $n; $j++) 
        {
            echo $elem[$j] . ", ";
        }
        echo "<br>";
    }
    echo "<br><br>";

    Factorial(5);
    echo "<br>";

    Power(2, 10);
    echo "<br><br>";

    Fibonacci(5, $cache);
    echo "Ряд Фиббоначи: ";
    for ($i = 0; $i < count($cache); $i++) 
    {
        echo $cache[$i] . " ";
    }
    echo "<br>";

    echo "Ряд Фиббоначи частично: ";
    $numberofnumbers = 2;
    for ($i = 0; $i < count($cache); $i++) 
    {
        echo $cache[$i] . " ";
        $numberofnumbers--;
        if ($numberofnumbers <= 0) break;
    }
    echo "<br>";
    ?>
</body>
</html>