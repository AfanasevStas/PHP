<?php

$title = "Массивы";    
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?=$title?></title>
</head>
<body>
    <h1><?=$title?></h1>
    <pre>
        <?php
            $arr1 = array(3, 5, 8, 13, 21);
            var_dump($arr1);
            $arr2 =
            [
                true,
                5,
                3.14,
                "Винни-Пух"
            ];
            var_dump($arr2);
        foreach ($arr2 as $element) 
        {
            echo "{$element} \t";
        }
        echo "<br>";

        $map1 = array
        (
            "Январь" => 1,
            "Февраль" => 2,
            "Март" => 3,
            "Апрель" => 4,
            "Май" => 5,
        );
        var_dump($map1);
        echo $map1["Май"];
        ?>
    </pre>
</body>
</html>