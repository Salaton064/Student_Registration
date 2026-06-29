<?php

include 'db.php';

$name = $_POST['fullname'];
$email = $_POST['email'];

$sql = "INSERT INTO students(fullname,email)
VALUES('$name','$email')";

if(mysqli_query($conn,$sql)){
echo "Student Registered Successfully!";
}
else{
echo "Registration Failed";
}

?>