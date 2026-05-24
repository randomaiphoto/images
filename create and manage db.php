<?php

$hostname = 'localhost';
$username = 'root';
$password = '';

$link = mysql_connect($hostname, $username, $password);

if (is_resource($link))
{
    echo "Connected Successfully <br/>";

    // CREATE DATABASE
    $sql = "CREATE DATABASE CollegeDB";
    mysql_query($sql, $link);

    // SELECT DATABASE
    mysql_select_db("CollegeDB", $link);

    // CREATE TABLE
    $sql = "CREATE TABLE Student(
        rno INT,
        sname VARCHAR(50)
    )";

    mysql_query($sql, $link);

    // INSERT DATA
    $sql = "INSERT INTO Student VALUES (1, 'John Doe')";

    mysql_query($sql, $link);

    // SELECT DATA
    $sql = "SELECT * FROM Student";

    $result = mysql_query($sql);

    echo "<br>Student Records:<br>";

    echo "<table border=1 cellpadding=10>";

    while ($row = mysql_fetch_array($result))
    {
        echo "<tr>";

        echo "<td>" . $row['rno'] . "</td>";

        echo "<td>" . $row['sname'] . "</td>";

        echo "</tr>";
    }

    echo "</table>";

    mysql_close($link);
}
else
{
    echo "Connection Failed";
}

?>