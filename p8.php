<?php

$input = $_GET['t1'];

echo "<table cellpadding=10>";

for ($i = $input; $i >= 1; $i -= 2)
{
    echo "<tr>";

    for ($j = 1; $j <= $i; $j++)
    {
        echo "<td>*</td>";
    }

    echo "</tr>";
}

echo "</table>";

?>