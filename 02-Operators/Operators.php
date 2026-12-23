<?php

$title = "Operators"   
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title> <?=$title?> </title>
</head>
<body>
    <h1> <?=$title?> </h1>
    <details>
        <summary>Арифметические операторы</summary>
        <h2>+,-,*,/,%</h2>
            <?php
            $a = 2;
            $b = 3;
            echo "{$a} + {$b} = " . $a+$b; echo '<br>';
            echo "{$a} - {$b} = " . $a-$b; echo '<br>';
            echo "{$a} * {$b} = " . $a*$b; echo '<br>';
            echo "{$a} / {$b} = " . $a/$b; echo '<br>';
            echo "{$a} % {$b} = " . $a%$b; echo '<br>';
            ?>
    </details>

    <details>
        <summary>Операторы присваивания: = += -= *= /= %= .=</summary>
        Оператор присваивания (=) - переменной слева, присваивает значение выражения справа
        <?php

        $a += $b; echo "+= {$a}<br>";
        $a -= $b; echo "-= {$a}<br>";
        $a *= $b; echo "*= {$a}<br>";
        $a /= $b; echo "/= {$a}<br>";
        $a %= $b; echo "%= {$a}<br>";
        $a **= $b; echo "**= {$a}<br>";

        $hello = "hello";
        $world = " world";
        $hello .= $world;
        echo $hello . "<br>";
        ?>
    </details>

    <details>
        <summary>Операторы сравнения</summary>
        == равно<br>
        !=, <> равно<br>
        === равно по типу данных и значению<br>
        !== равно по типу данных и значению<br>
        > больше<br>
        < меньше<br>
        >= больше или равно<br>
        <= меньше или равно<br>
    </details>

    <details>
        <summary>
            Логические операторы
        </summary>
        <h2>&& || !</h2>
    </details>

    <details>
        <summary>Управляющие структуры</summary>
        <table>
            <thead>
                <tr>
                    <td>Столбик 1</td> <td>Столбик 2</td> <td>Столбик 3</td>
                </tr>
            </thead>
            <tbody>
                <?php

                for ($i = 0; $i < 10; $i++) 
                {
                    echo '<tr>';
                    for ($j = 0; $j < 3; $j++) 
                    {
                        echo '<td>';
                        echo $i+$j;
                        echo '</dr>';
                    }
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>

        Таблица 2:

        <table>
            <thead>
                <tr>
                    <td>Столбик 1</td> <td>Столбик 2</td> <td>Столбик 3</td>
                </tr>
            </thead>
            <tbody>
                <?php for ($i = 0; $i < 10; $i++):?>
                <tr>
                    <?php for ($j = 0; $j < 3; $j++):?>
                    <td> <?=$i+$j?> </td>
                    <?php endfor?>
                </tr>
                <?php endfor?>
            </tbody>
        </table>

        <!--
        <?php for($i=1; $i < 7; $i++): ?>
        Control Structures <br>
        <?php endfor ?>
        -->
        </details>



</body>
</html>