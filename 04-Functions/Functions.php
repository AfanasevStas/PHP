<?php

function sum(...$numbers)
{
    $sum = 0;
    for ($i = 0; $i < count($numbers); $i++) 
    {
        $sum += $numbers[$i];
    }
}

function add(int &$a, int &$b)
{
    $a *= 10;
    $b *= 10;
    return $a + $b;
}

function cat($left, $right, $delimeter= '')
{
    static $last_delimeter = '';
    if($delimeter != '')$last_delimeter = $delimeter; 
    return $left . $last_delimeter . $right;
}

function print_value($value)
{
    echo $value . "<br>";
}
function Factorial2(int $n):int
{
    if ($n == 0)
        return 1;
    else
        return $n * Factorial2($n - 1);
}
?>


<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title></title>
</head>
<body>
    <h2>
        <?php

        $a = 2.77;
        $b = 3.14156;
        echo Factorial2(5). "<br>";
        echo print_value(add($a, $b));
        echo print_value($a);
        echo print_value($b);
        echo cat('Hello', 'World', '+') .'<br>';
        echo cat('Привет', 'Мир') .'<br>';
        echo cat('Hello', 'World', '-') .'<br>';
        echo cat('Привет', 'Мир') .'<br>';

        ?>
    </h2>
</body>
</html>