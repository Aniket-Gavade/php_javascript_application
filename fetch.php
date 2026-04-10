<?php

include "db.php";

$query = "SELECT * FROM employees ORDER BY id DESC";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['salary']; ?></td>

<td>

<button onclick="editEmployee(
<?php echo $row['id']; ?>,
'<?php echo $row['name']; ?>',
'<?php echo $row['email']; ?>',
'<?php echo $row['department']; ?>',
'<?php echo $row['salary']; ?>'
)">Edit</button>

<button onclick="deleteEmployee(<?php echo $row['id']; ?>)">
Delete
</button>

</td>

</tr>

<?php
}
?>