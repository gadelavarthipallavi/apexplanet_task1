<?php

include 'db.php';

$name = $_POST['name'];
$rollno = $_POST['rollno'];
$email = $_POST['email'];
$department = $_POST['department'];
$gender = $_POST['gender'];
$message = $_POST['message'];

$sql = "INSERT INTO students
(name, rollno, email, department, gender, message)

VALUES

('$name',
'$rollno',
'$email',
'$department',
'$gender',
'$message')";

if(mysqli_query($conn, $sql)){

    echo "Student Registered Successfully";

}
else{

    echo "Error";
}

?>