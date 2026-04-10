<?php

include "db.php";

$id = $_POST['id'];

$query = "DELETE FROM employees WHERE id='$id'";

if(mysqli_query($conn,$query))
{
echo "Employee Deleted";
}
else
{
echo "Error";
}

?>