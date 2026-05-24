<?php

$numbers = array(10, 45, 23, 67, 89, 12);

$largest = $numbers[0];
$size = count($numbers); // Using count() is more dynamic than hardcoding 6

for ($i = 1; $i < $size; $i++) {
    if ($numbers[$i] > $largest) {
        $largest = $numbers[$i]; // Fixed: assign the current number, not the first one
    }
}

echo "The largest number: " . $largest;

?>