<?php

include_once "header.php";
?>
<style>
    body {
        margin: 0;
        font-family: 'Arial', sans-serif;
        background-color: #ffffff; /* Light background */
        color: #1c1c1c; /* Dark text color for contrast */
    }

    .form {
        text-align: center; /* Center the title */
        margin: 20px 0; /* Margin above and below the title */
    }

    h1 {
        font-size: 2.5em;
        color: #1c1c1c; /* Dark color for the title */
    }

    form {
        max-width: 400px; /* Limit the width of the form */
        margin: 0 auto; /* Center the form */
        padding: 20px;
        border: 1px solid #444; /* Darker border */
        border-radius: 10px; /* Rounded corners */
        background-color: #2c2c2c; /* Dark form background */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); /* Darker shadow */
    }

    input[type="text"], input[type="password"] {
        width: 100%; /* Full width inputs */
        padding: 10px; /* Padding for inputs */
        margin: 10px 0; /* Space between inputs */
        border: 1px solid #666; /* Darker border for inputs */
        border-radius: 5px; /* Rounded corners for inputs */
        font-size: 1em; /* Font size for inputs */
        background-color: #333; /* Dark input background */
        color: #ffffff; /* White text color in inputs */
    }

    input[type="text"]:focus, input[type="password"]:focus {
        border-color: #1c1c1c; /* Highlight border on focus */
        outline: none; /* Remove default outline */
    }

    button {
        width: 100%; /* Full width button */
        padding: 10px; /* Padding for button */
        background-color: #ffffff; /* White button background */
        border: none; /* Remove default border */
        border-radius: 5px; /* Rounded corners for button */
        color: #1c1c1c; /* Dark text color for button */
        font-size: 1em; /* Font size for button */
        cursor: pointer; /* Pointer cursor on hover */
        transition: background-color 0.3s, color 0.3s; /* Smooth transition */
    }

    button:hover {
        background-color: #1c1c1c; /* Dark background on hover */
        color: #ffffff; /* White text on hover */
    }

    p {
        text-align: center; /* Center align the paragraph */
        margin-top: 20px; /* Space above the paragraph */
        color: #1c1c1c; /* Dark color for the paragraph text */
    }

    a {
        color: #1c1c1c; /* Link color */
        text-decoration: none; /* Remove underline */
    }

    a:hover {
        text-decoration: underline; /* Underline on hover */
    }
</style>

<div class="form">
    <b><h1><center>Country Cafe</center></h1></b>
</div>
<form action="includes/signup.inc.php" method="post">
    <input type="text" id="Fullname" name="name" placeholder="Name" required>
    <input type="text" id="email" name="email" placeholder="Email" required>
    <input type="text" id="Username" name="uid" placeholder="Username" required><br>
    <input type="password" id="password" name="password" placeholder="Password" required><br>
    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required><br>
    <button name="submit" type="submit">Register</button>
</form>
<p>Already have an account? Login.<a href="login.php">  Login</a></p>

<?php

include_once "footer.php";
?>
