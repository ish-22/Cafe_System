<?php
function emptyInputsSignup( $name,$email,$username,$password, $confirm_Password){
return empty($name)||empty($email)||empty($username)||empty($password)||empty($confirm_Password);
$result = true;
}


function invalidUid( $username){
  
    if (!preg_match("/^[a-zA-Z0-9]*$/",$username)){
    $result = true;
    }
    
    else  {
        $result = false;
    }
return $result;
}

function invalidEmail( $email){
   return !filter_var($email, FILTER_VALIDATE_EMAIL);
}


function pwdmatch($password, $confirm_Password){
 
    return $password !== $confirm_Password;
   
    }
    
 

function uidExist($conn, $username, $email){
    $sql = "Select * From users Where usersUid = ? or usersEmail = ?;";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt,$sql)){
header ("Location:../signup.php?error=1stmtfailed");
exit();
    }

    mysqli_stmt_bind_param($stmt,"ss",$username,$email);
    mysqli_stmt_execute($stmt);
    $resultDate = mysqli_stmt_get_result($stmt);

    if($row = mysqli_fetch_assoc($resultDate)){
        return $row;
    }else{
        return false;
    }
    mysqli_stmt_close($stmt);
}

function createUser($conn,$name,$email,$username,$password){
    $sql = "Insert Into users (usersname,usersEmail,usersUid,usersPwd)  Values(?,?,?,?);";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt,$sql)){
header ("Location:../signup.php?error=stmtfailed");
exit();
    }
    $hashedPassword = password_hash($password,PASSWORD_DEFAULT);
    mysqli_stmt_bind_param($stmt,"ssss",$name,$email,$username,$hashedPassword);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location:../login.php?error=registrationsuccess");
    exit();
}
//login

function emptyInputsLogin ($username,$password){
    return empty($username) || empty($password);
}

function loginuser ($conn,$email,$password) {
    $uidExist = emailExists ($conn,$email);
    if ($uidExist===false){
header("location:../login.php?error=Invalidlogin");
exit();
    }

    $hashedPassword = $uidExist['userspwd'];
    $checkpwd = password_verify($password, $hashedPassword);
   
    if ($checkpwd===false) {
    header('Location:../login.php?error=wronglogin');
    exit();
    } else {
    session_start();
    $_SESSION['useremail'] = $uidExist['usersEmail'];
    $_SESSION['password'] = $uidExist['userspwd'];
    header("Location: ../homepage.php");
    exit();
    }
   }
   
   function emailExists($conn, $email) {
    $sql = "SELECT * FROM users WHERE UsersEmail = ?;";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
    header("Location: ../login.php?error=stmtfailed");
    exit();
    }


    
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $resultData = mysqli_stmt_get_result($stmt);
   
    if ($row = mysqli_fetch_assoc($resultData)) {
    return $row; // User found
    } else {
    return false; // No user found
    }
    
   }
