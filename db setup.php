<?php

$hostname = 'localhost';

$username = 'root';

$password = '';

// DATABASE CONNECTION
$link = mysql_connect($hostname, $username, $password);

if (is_resource($link))
{
    echo "Connected Successfully <br/>";

    // CREATE DATABASE
    $sql = "CREATE DATABASE IF NOT EXISTS TEST";

    if (mysql_query($sql, $link))
    {
        echo "Database Ready <br/>";
    }
    else
    {
        die("Error in Database Creation <br/>" . mysql_error());
    }

    // SELECT DATABASE
    if (mysql_select_db("TEST", $link))
    {
        echo "Database Selected <br/>";
    }
    else
    {
        die("Error selecting database <br/>" . mysql_error());
    }

    // CREATE TABLE
    $sql = "CREATE TABLE IF NOT EXISTS exerciseusers
    (
        USERNAME VARCHAR(100) UNIQUE,
        PASSWORD_HASH CHAR(40),
        PHONE VARCHAR(10)
    )";

    if (mysql_query($sql, $link))
    {
        echo "Table Ready <br/>";
    }
    else
    {
        die("Error creating table <br/>" . mysql_error());
    }
}
else
{
    die("Unable to connect database");
}

?>