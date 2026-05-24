<?php

$str = $_GET['str'];
$num = $_GET['num'];

echo "Original String: " . $str . "<br>";

echo "String Length: " . strlen($str) . "<br>";

echo "Uppercase: " . strtoupper($str) . "<br>";

echo "Reversed String: " . strrev($str) . "<br>";

echo "<br>";

echo "Original Number: " . $num . "<br>";

echo "Square Root: " . sqrt($num) . "<br>";

?>