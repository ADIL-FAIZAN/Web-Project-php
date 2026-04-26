<?php
include("../config/db.php");

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if($name == '' || $email == '' || $password == '' || $confirm_password == '' ){

 echo "kindly Fill All The Fields!";
    exit();

}

if ($password != $confirm_password) {
    echo "Passwords do not match";
    exit();
}


$query = "Select * from users where email = '$email'";

$result = $conn->query($query);

if($result->num_rows>0){

 echo "User Already Exist!";
 exit();

}

$sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    header("Location: ./login.php");
exit();
} else {
    echo "Error: " . $conn->error;
}
?>