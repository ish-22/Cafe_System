<?php 
if (isset($_POST["submit"])){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $username = $_POST["uid"];
    $password = $_POST["password"];
    $confirm_Password= trim($_POST["confirm_password"]);

  require_once 'dbh.inc.php';
  require_once 'functions.inc.php';

  $emptyInput = emptyInputsSignup( $name, $email, $username, $password, $confirm_Password);
  $invalidUid =invalidUid($username);
  $invalidEmail =invalidEmail($email);
  $confirm_Password=pwdMatch($password,$confirm_Password);
  $uidExists =uidExist($conn,$username,$email);



  if ($emptyInput!==false){
header("Location:../signup.php?error=emptyinput");
    exit();
  }

  if ($invalidUid!==false){
    header("Location:../signup.php?error=InvalidUid");
        exit();
      }

      if ( $invalidEmail!==false){
        header("Location:../signup.php?error=InvalidEmail");
            exit();
          }

          if ($confirm_Password!==false){
            header("Location:../signup.php?error=Password don't match");
                exit();}

                if ($uidExists!==false){
                    header("Location:../signup.php?error=Username taken");
                        exit();
                }

 createUser($conn,$name,$email,$username,$password);

}
else {

    header('location:../login.php');

}

