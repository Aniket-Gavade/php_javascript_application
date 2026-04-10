<?php

include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$department = $_POST['department'];
$salary = $_POST['salary'];

$query = "INSERT INTO employees (name,email,department,salary,joining_date)
VALUES ('$name','$email','$department','$salary',NOW())";

if(mysqli_query($conn,$query))
{
echo "Employee Added Successfully";
}
else
{
echo "Error";
}

?>