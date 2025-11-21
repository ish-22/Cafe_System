<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Country Cafe</title>
    
    <!-- Add your CSS file link -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        /* Header Styling */
        header {
            background-color: #333;
            padding: 10px 0;
            text-align: center;
        }

        header h1 {
            color: white;
            font-size: 2.5em;
            font-family: 'Georgia', serif;
            margin: 0;
        }

        nav {
            margin-top: 10px;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-size: 1.2em;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Header Styling */
header {
    background-color: #333;
    padding: 10px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-left: 20px;
    padding-right: 20px;
}

header h1 {
    color: white;
    font-size: 2.5em;
    font-family: 'Georgia', serif;
    margin: 0;
}

nav {
    display: flex;
    align-items: center;
}

nav a {
    color: white;
    margin: 0 15px;
    text-decoration: none;
    font-size: 1.2em;
}

nav a:hover {
    text-decoration: underline;
}

/* Logo Styling */
.logo img {
    height: 60px; /* Adjust this value as needed */
    width: auto;
    margin-right: 20px; /* Space between logo and navigation items */
}

.logo {
    display: flex;
    align-items: center;
}
    </style>
</head>
<body>

<header>
    <h1>Country Cafe</h1>
    <nav>
        <div class="logo">
        <img src="images/download (4).jpg" alt="logo"/>
    
    </nav>
    </div>
</header>


<style>
    body {
        margin: 0;
        font-family: 'Georgia', serif;
        background-color: #1c1c1c; /* Dark background */
        color: white;
    }

    .container {
        position: relative;
        text-align: right;
        padding: 50px;
        height: 100vh;
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    .content {
        max-width: 600px;
        padding-right: 50px;
    }

    .content h1 {
        font-size: 3em;
        font-style: italic;
        font-weight: 400;
        margin: 0;
    }

    .content p {
        font-size: 1.1em;
        color: #ccc;
        line-height: 1.6;
    }

    .image-container {
        position: absolute;
        left: 50px;
        bottom: 50px;
        max-width: 350px;
    }

    .image-container img {
        width: 100%;
        border-radius: 5px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.7); /* Subtle shadow */
    }

    /* Button Styling */
    .buttons-container {
        text-align: center;
        margin: 20px;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        margin: 10px;
        font-size: 1.1em;
        color: white;
        background-color: #4CAF50;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn:hover {
        background-color: #45a049;
    }
</style>

<div class="container">
    <div class="content">
        <h1><center><b>Country Cafe</b></center></h1>

        <p><b>**About Us**<br><br>

        About Feane - Our Story
        At Feane, we believe food is not just about sustenance—it's about experience. Our journey began in 2010, when a small group of food enthusiasts, united by their love for classic burgers and fast, flavorful meals, decided to create a space where anyone could enjoy high-quality fast food with a twist...
        </b></p>

        <!-- Buttons Section -->
        <div class="buttons-container">
            <a href="stafflogin.php" class="btn">Staff</a>
            <a href="adminlogin.php" class="btn">Admin</a>
        </div>
    </div>


<style>
    /* Footer Styling */
    footer {
        background-color: #333;
        padding: 20px 0;
        color: white;
        text-align: center;
        margin-top: 50px;
        position: absolute;
        width: 100%;
        bottom: 0;
    }

    footer p {
        font-size: 1em;
        margin: 0;
    }

    footer a {
        color: #4CAF50;
        text-decoration: none;
    }

    footer a:hover {
        text-decoration: underline;
    }
</style>

<footer>
    <p> 2024 Country Cafe. All Rights Reserved | <a href="privacy.php">Privacy Policy</a></p>
</footer>

</body>
</html>
