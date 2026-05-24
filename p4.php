<?php

$num = $_GET['num'];
$a = 0;
$b = 1;
echo "Fibonacci Series: <br>";

for($i = 1; $i<=$num; $i++)
{
	echo $a . " ";
	$c = $a + $b;
	$a = $b;
	$b = $c;
}

?>
