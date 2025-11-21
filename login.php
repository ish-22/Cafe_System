<?php include_once "header.php"; ?>

<style>
    /* General Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-image: url('includes/download (6).jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    header {
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 20px;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        font-size: 24px;
        text-align: center;
    }

    .content {
        background-color: rgba(255, 255, 255, 0.9);
        padding: 40px;
        border-radius: 15px;
        width: 400px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .content h1 {
        font-size: 2.5em;
        margin-bottom: 30px;
        color: #333;
    }

    .content form {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .content form label {
        font-size: 1.2em;
        color: #333;
        margin-bottom: 5px;
        align-self: flex-start;
    }

    .content form input[type="text"],
    .content form input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 1.1em;
    }

    .content form button {
        background-color: #28a745;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 5px;
        font-size: 1.1em;
        cursor: pointer;
        width: 100%;
        transition: background-color 0.3s ease;
    }

    .content form button:hover {
        background-color: #218838;
    }

    .content p {
        margin-top: 20px;
        font-size: 1.1em;
    }

    .content a {
        color: #007bff;
        text-decoration: none;
    }

    .content a:hover {
        text-decoration: underline;
    }

    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .content {
            width: 90%;
            padding: 20px;
        }

        .content h1 {
            font-size: 2em;
        }

        .content form input[type="text"],
        .content form input[type="password"] {
            font-size: 1em;
        }

        .content form button {
            font-size: 1em;
        }
    }
</style>

<header>
    <div>Country Cafe</div>
</header>

<div class="content">
    <h1>Country Cafe</h1>
    <form action="includes/login.inc.php" method="post">
        <label for="Email">Email</label>
        <input type="text" id="Email" name="uid" placeholder="Email" required>

        <label for="Password">Password</label>
        <input type="password" id="Password" name="Password" placeholder="Password" required>

        <button name="submit" type="submit">Login</button>
    </form>
    <p>New to Country Cafe? <a href="signup.php">Register Here.</a></p> 
</div>

<?php include_once "footer.php"; ?>
