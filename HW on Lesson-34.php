<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title></title>
</head>
<body>
        <?php

        $number = 8;
        $result = [];
        for ($i = 0; $i <= 19; $i++) 
        {
            if ($i == 0 || $i == 19) 
            {
                echo '&nbsp;&nbsp;&nbsp;A B C D E F G H' . "<br>";
            }

            if ($i == 2 || $i == 4 || $i == 8 || $i == 10 || $i == 12 || $i == 14 || $i == 16 || $i == 18) 
            {
                echo "{$number}" . '|_ |_ |_ |_ |_ |_ |_ |_ |' . "{$number}" . "<br>";
                $number = $number - 1;
            }
        }

        echo "<br>";

        for ($i = 0; $i <= 10; $i++) 
        {
            $result[$i][0] = 1;            
            for ($j = 1; $j < $i; $j++) 
            {
                $result[$i][$j] = $result[$i - 1][$j - 1] + $result[$i - 1][$j];
            }
            $result[$i][$i] = 1;
        }
        foreach ($result as $row) 
        {
            echo join(" ", $row) . "<br>";
        }
        ?>
</body>
</html>