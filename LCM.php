<?php

$n1 = $_GET['n1'];

$n2 = $_GET['n2'];

$max = ($n1 > $n2) ? $n1 : $n2;

while (1)
{
    if ($max % $n1 == 0 && $max % $n2 == 0)
    {
        echo "LCM is: " . $max;
        break;
    }

    $max++;
}

?>