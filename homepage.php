<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Country Cafe - Fast Food Restaurant</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #fff;
            color: #333;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #000;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            margin: 0 20px;
        }

        nav ul li a {
            color: #fbfcfc;
            text-decoration: none;
            font-size: 16px;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: #ffcc00;
        }

        /* Logout Button (Fixed at bottom-right corner) */
        .logout-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #fbfcfc;
            color: #000;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
            z-index: 1000; /* To ensure it's on top */
        }

        .logout-btn:hover {
            background-color: #ffb300;
        }

        /* Hero Section */
        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 50px;
            background-image: url('includes/download (2).jpg');
            background-size: cover;
            background-position: center;
            flex: 1;
            color: #fbfcfc;
        }

        .hero-content {
            max-width: 50%;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .order-now-btn {
            background-color: #ffcc00;
            color: #fbfcfc;
            padding: 15px 30px;
            text-decoration: none;
            font-size: 16px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .order-now-btn:hover {
            background-color: #ffb300;
        }

        .hero-image {
            max-width: 50%;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

    </style>
</head>
<body>
    <!-- Navbar -->
    <header>
        <div class="logo">Country Cafe</div>
        <nav>
            <ul class="nav-links">
                <li><a href="menu.php">Menu</a></li>
                <li><a href="#">Offers</a></li>
                <li><a href="#">Book Table</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Country Cafe</h1>
            <p>
                Galle Rd, Moratuwa...<br>
                Contact: 0765274750
            </p>
        </div>
        <div class="hero-image">
            <!-- Optional: Image if needed
            <img src="includes/Homepagepic.jpg" alt="Burger and Fries"> -->
        </div>
    </section>

    <!-- Logout Button -->
    <a href="login.php" class="logout-btn" onclick="confirmLogout(event)">Logout</a>

    <script>
        function confirmLogout(event) {
            event.preventDefault(); // Prevents immediate navigation
            var confirmAction = confirm("Do you want to log out?");
            if (confirmAction) {
                window.location.href = 'login.php'; // Redirect to login page
            } else {
                // User canceled the logout, so do nothing
                console.log("User canceled logout.");
            }
        }
    </script>
</body>
</html>
