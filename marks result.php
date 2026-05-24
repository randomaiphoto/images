<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Details</title>
</head>

<body>

<h2>Enter Student Details</h2>

<form method="post" action="marks.php">

Roll No:
<input type="text" name="rno" required><br><br>

Name:
<input type="text" name="name" required><br><br>

Class:
<input type="text" name="class" required><br><br>

<input type="submit" value="Next">

</form>

</body>
</html>

<?php
session_start();

// Store student details in session
$_SESSION['rno'] = $_POST['rno'];

$_SESSION['name'] = $_POST['name'];

$_SESSION['class'] = $_POST['class'];

?>

<!DOCTYPE html>
<html>

<head>
    <title>Enter Marks</title>
</head>

<body>

<h2>Enter Marks (Out of 100)</h2>

<form method="post" action="result.php">

Data Warehouse Data Mining:
<input type="number" name="m1" max="100" required><br><br>

Data Science:
<input type="number" name="m2" max="100" required><br><br>

Web Programming:
<input type="number" name="m3" max="100" required><br><br>

Software Project Management:
<input type="number" name="m4" max="100" required><br><br>

Indian Culture:
<input type="number" name="m5" max="100" required><br><br>

Digital Marketing:
<input type="number" name="m6" max="100" required><br><br>

<input type="submit" value="Show Result">

</form>

</body>
</html>

<?php

session_start();

// Retrieve student details
$rno = $_SESSION['rno'];

$name = $_SESSION['name'];

$class = $_SESSION['class'];

// Retrieve marks
$m1 = $_POST['m1'];

$m2 = $_POST['m2'];

$m3 = $_POST['m3'];

$m4 = $_POST['m4'];

$m5 = $_POST['m5'];

$m6 = $_POST['m6'];

// Calculate total and percentage
$total = $m1 + $m2 + $m3 + $m4 + $m5 + $m6;

$percentage = $total / 6;

?>

<!DOCTYPE html>
<html>

<head>
    <title>Mark List</title>
</head>

<body>

<h2>Student Mark List</h2>

<p><strong>Roll No:</strong> <?php echo $rno; ?></p>

<p><strong>Name:</strong> <?php echo $name; ?></p>

<p><strong>Class:</strong> <?php echo $class; ?></p>

<h3>Marks</h3>

<ul>

<li>Data Warehouse Data Mining:
<?php echo $m1; ?></li>

<li>Data Science:
<?php echo $m2; ?></li>

<li>Web Programming:
<?php echo $m3; ?></li>

<li>Software Project Management:
<?php echo $m4; ?></li>

<li>Indian Culture:
<?php echo $m5; ?></li>

<li>Digital Marketing:
<?php echo $m6; ?></li>

</ul>

<p><strong>Total:</strong>
<?php echo $total; ?></p>

<p><strong>Percentage:</strong>
<?php echo number_format($percentage, 2); ?>%</p>

</body>
</html>