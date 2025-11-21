<?php

@include 'config.php';

if(isset($_POST['add_staff'])){

 $staff_name = $_POST['staff_name'];
 $staff_email = $_POST['staff_email'];
 $staff_password = $_POST['staff_password'];
 $staff_confirmpassword= $_POST['staff_confirmpassword'];
 
 

 if(empty($staff_name) || empty($staff_email) ||empty($staff_password)||empty($staff_confirmpassword)){
 $message[] = 'please fill out all';
 }else if ($staff_password !=$staff_confirmpassword) {
$message[] = 'Password does not match.';
 

 } else { 
    
    $hashed_password = password_hash( $staff_confirmpassword, PASSWORD_DEFAULT);

    $insert = "INSERT INTO usersstaff(Usersname,UserEmail,Userpassword) VALUES ('$staff_name','$staff_email','$staff_password')";
    $upload = mysqli_query(mysql:$conn,query:$insert);

    if ($upload){
        $message[] = 'Staff member add succesful..';
    } else {
        $message[]= 'Staff member add unsuccesful..';
    }
 }
 
}
;

if(isset($_GET['delete'])){
 $id = $_GET['delete'];
 mysqli_query($conn, "DELETE FROM usersstaff WHERE id = $id");
 header('location:addstaff.php');
};

?>


<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>admin page</title>

 <!-- font awesome cdn link -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css
">
<style>

   /* Reset some default styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background-color: #f4f4f4;
    color: #333;
    font-size: 16px;
}

/* Message styling */
.message {
    display: inline-block;
    background-color: #ff6b6b;
    color: #fff;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
}

/* Container */
.container {
    width: 80%;
    margin: 50px auto;
    background-color: #fff;
    padding: 20px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
}

/* Form container */
.admin-product-form-container {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    margin-bottom: 50px;
}

form {
    width: 100%;
    max-width: 500px;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    background-color: #fafafa;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
}

form h3 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 22px;
}

form input[type="text"],
form input[type="number"],
form input[type="file"],
form input[type= "password"],
form select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

form .btn {
    display: inline-block;
    background-color: #28a745;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-align: center;
    width: 100%;
    font-size: 16px;
}

form .btn:hover {
    background-color: #218838;
}

/* Product display */
.product-display {
    margin-top: 20px;
}

.product-display-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
}

.product-display-table th, 
.product-display-table td {
    padding: 15px;
    text-align: center;
    border: 1px solid #ddd;
}

.product-display-table th {
    background-color: #333;
    color: white;
}

.product-display-table td img {
    width: 100px;
    height: auto;
    border-radius: 5px;
}

.product-display-table .btn {
    background-color: #dc3545;
    color: white;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 5px;
}

.product-display-table .btn:hover {
    background-color: #c82333;
}

 /* Navigation bar */
 .navbar {
            background-color: #333;
            padding: 10px;
            text-align: center;
        }

        .navbar a {
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            font-size: 18px;
        }

        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }

        .navbar .logout-btn {
            background-color: #dc3545;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            margin-left: 10px;
        }

        .navbar .logout-btn:hover {
            background-color: #c82333;
        }

</style>
 
</head>
<body>
<!-- Navigation bar -->
<div class="navbar">
    <a href="adminpage.php">Add Food</a>
    <a href="addpromotions.php">Promotions</a>
    <a href="specialevents.php">Special Events</a>
    <a href="categories.php">Add New Categories</a>
    <a href="vieworders.php">View Orders</a>
    <a href="booktable.php">View Booking Table</a>
    <a href="addstaff.php">Add Staff Members</a>
    <form method="post" style="display: inline;">
    <a href="adminindex.php" class="logout-btn">Logout</a>
    </form>
</div>
<?php

if(isset($message)){
 foreach($message as $message){
 echo '<span class="message">'.$message.'</span>';
 }
}

?>
 
<div class="container">

 <div class="admin-product-form-container">

 <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
 <h3>Add Staff Member</h3>
 <input type="text" placeholder="enter staff name" name="staff_name" class="box">
 <input type="email" placeholder="enter staff email" name="staff_email" class="box">
 <input type="password" placeholder="staff password" name="staff_password" class="box">
 <input type="password" placeholder="enter staff confirmpassword" name="staff_confirmpassword" class="box">
 
 <input type="submit" class="btn" name="add_staff" value="add staff">
 </form>

 </div>

 <?php

 $select = mysqli_query($conn, "SELECT * FROM usersstaff");
 
 ?>
    <div class="product-display">
   <table class="product-display-table">
      <thead>
         <tr>
            <th>Member name</th>
            <th>Email</th>
            <th>action</th>
           
         </tr>
      </thead>
      <tbody>
         <?php 
         // Assuming $select is a valid result from your query
         while($row = mysqli_fetch_assoc($select)) { ?>
            <tr>
               <td><?php echo $row['Usersname']; ?></td>
               <td><?php echo $row['UserEmail']; ?></td>
              
               
               <td>
                  
                  <a href="addstaff.php?delete=<?php echo $row['id']; ?>" class="btn"> 
                     <i class="fas fa-trash"></i> delete 
                  </a>
               </td>
            </tr>
         <?php } ?>
      </tbody>
   </table>
</div>


</div>


</body>
</html>