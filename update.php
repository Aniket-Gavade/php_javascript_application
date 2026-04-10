<?php

include "db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$department = $_POST['department'];
$salary = $_POST['salary'];

$query = "UPDATE employees SET 
name='$name',
email='$email',
department='$department',
salary='$salary'
WHERE id='$id'";

if(mysqli_query($conn,$query))
{
echo "Employee Updated";
}
else
{
echo "Error";
}

?>