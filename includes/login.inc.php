<?php 
if (isset($_POST["submit"])){
    $username = $_POST["uid"];
    $password = $_POST["Password"];

  require_once 'dbh.inc.php';
  require_once 'functions.inc.php';


  if(emptyInputsLogin($username,$password)!==false){
    header("Location../login.php?=emptyinput");
    exit();
  }

  loginuser($conn,$username,$password);

}
else {

    header('location:../login.php');

}