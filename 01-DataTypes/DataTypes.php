<?php

$title = "PHP Syntax & DataTypes";
$last_name = "Colins";
$first_name = "Phill";
$age = 50;
$heredoc = <<<HEREDOC
\nFirst name: $first_name;
Last name: $last_name;
Age: $age;\n
HEREDOC;

$newdoc = <<<'NEWDOC'
\nFirst name: $first_name;
Last name: $last_name;
Age: $age;\n
NEWDOC;

$concatenation = $last_name .' '. $first_name .' '. $age ." лет.";
$interpol = "{$last_name} {$first_name} {$age} лет.";
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title> <?php echo $title ?> </title>
</head>
<body>
    <h1> <?=$title?> </h1>
    <details>
        <summary>Синтаксис</summary>
        <?php echo "Вывод на экран производится при помощи ключевого слова 'echo'" ?>
        <p/>
        <?= "Возвращает значение в разметку" ?>

        <h3> <?= $concatenation ?> </h3>
        <h3> <?= $interpol ?> </h3>
            <pre>
                <h3> <?= $heredoc ?> </h3>
                <h3> <?= $newdoc ?> </h3>
            </pre>
    </details>
    <details>
        <summary>Типы данных</summary>
        <pre>            
             <h3>
                 <?php

                 if ('0')
                     echo "true";
                 else
                     echo "false";
                 ?>
             </h3>
             <pre>
                 <h3>int</h3>
                 <?php

                 echo "PHP_INT_SIZE:" . PHP_INT_SIZE . '<br>';
                 echo "int range:" . PHP_INT_MIN . '...' . PHP_INT_MAX;
                 ?>
             </pre>
             <h3>float</h3>
             <?php

             echo 'float range:' . PHP_FLOAT_MIN . '...' . PHP_FLOAT_MAX;
             ?>
             <pre>
                 <?php

                 echo var_dump(12.3);
                 echo is_int(12.3);
                 echo (int) 12.3;
                 ?>
             </pre>
        </pre>
    </details>

    <details>
        <summary>Константы</summary>
        <pre>
            <?php

            if (true) 
            {
                //const PI = 3.14;
                //echo PI;
                echo '<br>';

                define('EPSILON', 2.7);
                echo EPSILON;
                echo '<br>';

                define('BUFFER_SIZE', 10*1024);
                echo BUFFER_SIZE;
                echo '<br>';
            }
            const PREFIX = 'OPTION';
            define(PREFIX . '_1', 1);
            define(PREFIX . '_2', 2);
            define(PREFIX . '_3', 3);
            echo OPTION_3;
            echo '<br>';
            ?>
        </pre>
    </details>
</body>
</html>