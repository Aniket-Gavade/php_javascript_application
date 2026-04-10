function loadEmployees()
{
$.ajax({
url:"fetch.php",
type:"GET",
success:function(data){
$("#employeeTable").html(data);
}
});
}

function addEmployee()
{
var name=$("#name").val();
var email=$("#email").val();
var department=$("#department").val();
var salary=$("#salary").val();

$.ajax({
url:"add.php",
type:"POST",
data:{
name:name,
email:email,
department:department,
salary:salary
},
success:function(response){
alert(response);
loadEmployees();
}
});
}

function deleteEmployee(id)
{
$.ajax({
url:"delete.php",
type:"POST",
data:{id:id},
success:function(response){
alert(response);
loadEmployees();
}
});
}

function editEmployee(id,name,email,department,salary)
{
$("#name").val(name);
$("#email").val(email);
$("#department").val(department);
$("#salary").val(salary);

$("#name").attr("data-id",id);
}

function updateEmployee()
{
var id=$("#name").attr("data-id");

var name=$("#name").val();
var email=$("#email").val();
var department=$("#department").val();
var salary=$("#salary").val();

$.ajax({
url:"update.php",
type:"POST",
data:{
id:id,
name:name,
email:email,
department:department,
salary:salary
},
success:function(response){
alert(response);
loadEmployees();
}
});
}

$(document).ready(function(){
loadEmployees();
});