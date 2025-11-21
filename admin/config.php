<?php 
$servername = "localhost";
$dbUsername ="ishan";
$dbPassword = 'P82qlbYOCJbtZS-U';
$dbName = "countrycafe_login";

$conn = mysqli_connect($servername, $dbUsername, $dbPassword, $dbName);



if (!$conn) {

    die("connection failed :" .mysqli_connect_error());


}else{
    echo"Database connection successful!";}