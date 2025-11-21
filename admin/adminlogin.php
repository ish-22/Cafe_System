<?php
// Start session to handle login
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Simple login check for admin credentials
    if ($email == 'admin@gmail.com' && $password == 'admin') {
        // Redirect to adminpage.php
        header('Location: adminpage.php');
        exit;
    } else {
        // If credentials are wrong, show an error message
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    
    <!-- Add CSS styles for the form -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            font-family: 'Georgia', serif;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 1.1em;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .login-btn {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .login-btn:hover {
            background-color: #45a049;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>

    <?php
    if (isset($error)) {
        echo "<p class='error-message'>{$error}</p>";
    }
    ?>

    <form action="adminlogin.php" method="post">
        <div class="form-group">
            <label for="email">Enter Email:</label>
            <input type="email" name="email" id="email" required placeholder="admin@gmail.com">
        </div>
        <div class="form-group">
            <label for="password">Enter Password:</label>
            <input type="password" name="password" id="password" required placeholder="admin">
        </div>
        <div class="form-group">
            <input type="submit" name="login" value="Login" class="login-btn">
        </div>
    </form>
</div>

</body>
</html>
