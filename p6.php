<?php

$n1 = $_GET['n1'];
$n2 = $_GET['n2'];

$hcf = 1;

for($i = 1; $i <= $n1 && $i <= $n2; $i++)
{
	if($n1 % $i == 0 && $n2 % $i == 0)
	{
		$hcf = $i;
	}	
}

echo "HCF is: " .$hcf;

?>