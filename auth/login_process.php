<?php
include("../config/db.php");

$email = $_POST['email'];
$password = $_POST['password'];

if($email == '' || $password == ''){

 echo "kindly Fill All The Fields!";
 exit();

}

$query = "Select * from users where email = '$email'";
$result = $conn->query($query);

if($result->num_rows==0){

 echo "incorrect email!";
 exit();

}

$user = $result->fetch_assoc();
   
if ($password != $user['password']) {

    echo "incorrect password!";
    exit();

}


session_start();
$_SESSION['user_email'] = $email;


header("Location: ../home.php");
exit();


?>