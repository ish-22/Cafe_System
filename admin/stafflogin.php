<?php

@include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get email and password from POST request
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to find user by email
    $sql = "SELECT * FROM usersstaff WHERE UserEmail = ?";
    $stmt = $conn->prepare($sql);

    // Check if the preparation was successful
    if ($stmt === false) {
        die('Error in SQL query: ' . htmlspecialchars($conn->error));
    }

    // Bind the email parameter and execute the query
    $stmt->bind_param('s', $email);
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    // Check if a user with the given email exists
    if ($result->num_rows > 0) {
        // Fetch the user's data
        $user = $result->fetch_assoc();

        // Use password_verify() to check the entered password against the hashed password
        if (password_verify($password, $user['Userpassword'])) {
            // Password matches, redirect to staff details page
            header("Location: staffhomepage.php");
            exit();
        } else {
            // Incorrect password
            $error = "Incorrect password.";
        }
    } else {
        // Email not found
        $error = "No user found with that email.";
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>



<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login</title>
    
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
    <h2>Staff Login</h2>

    <?php
    if (isset($error)) {
        echo "<p class='error-message'>{$error}</p>";
    }
    ?>

    <form action="stafflogin.php" method="post">
        <div class="form-group">
            <label for="email">Enter Email:</label>
            <input type="email" name="email" id="email" required placeholder="staff@gmail.com">
        </div>
        <div class="form-group">
            <label for="password">Enter Password:</label>
            <input type="password" name="password" id="password" required placeholder="staff">
        </div>
        <div class="form-group">
            <input type="submit" name="login" value="Login" class="login-btn">
        </div>
    </form>
</div>

</body>
</html>
