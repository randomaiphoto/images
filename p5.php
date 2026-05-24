<?php

$num = $_GET['num'];
$temp = $num;
$sum = 0;

while($num>0)
{
	$digit = $num % 10;
	$sum = $sum + ($digit*$digit*$digit);
	$num = (int) ($num/10);
}

if($sum == $temp)
	echo $temp . "is a armstrong number";
else
	echo $temp . "is not a armstrong number";

?>