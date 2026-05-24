<?php

$hostname = 'localhost';
$username = 'root';
$password = '';
$dbname = 'collegedb';

$link = mysql_connect($hostname, $username, $password);

if (is_resource($link))
{
    mysql_select_db($dbname, $link);

    $uname = $_POST['username'];

    $pass = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE username='$uname'
            AND password='$pass'";

    $result = mysql_query($sql);

    if (!$result)
    {
        echo "Query Error: " . mysql_error();
        exit();
    }

    if (mysql_num_rows($result) == 1)
        echo "Login Successful" . "<br>Welcome, " . $uname;
    else
        echo "Invalid Username or Password";

    mysql_close($link);
}
else
{
    echo "Unable to connect database";
}

?>