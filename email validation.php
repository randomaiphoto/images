<?php

$email = $_GET['email'];

$at = 0;
$dot = 0;

// loop through string manually
for ($i = 0; $i < strlen($email); $i++)
{
    if ($email[$i] == '@')
        $at++;

    if ($email[$i] == '.')
        $dot++;
}

// basic validation
if ($at == 1 && $dot >= 1)
    echo $email . " is a Valid Email ID";
else
    echo $email . " is an Invalid Email ID";

?>