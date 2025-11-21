<?php 
$servername = "localhost";
$dbUsername ="Ishan";
$dbPassword = "seeba258#";
$dbName = "countrycafe_login";

$conn = mysqli_connect($servername, $dbUsername, $dbPassword, $dbName);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Database connection successful!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CountryCafe Website</title>

    <!-- Link our CSS file -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        /* General Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #343a40;
        }
        a {
            color: #ff6b81;
            text-decoration: none;
            transition: color 0.3s;
        }
        a:hover {
            color: #ff4757;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 2%;
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.7);
            padding: 10px 0;
        }
        .logo {
            float: left;
            width: 15%;
        }
        .menu {
            float: right;
        }
        .menu ul {
            list-style: none;
            display: flex;
        }
        .menu ul li {
            margin-left: 20px;
            font-weight: bold;
            line-height: 60px;
        }

        /* Food Search Section */
        .food-search {
            background-image: url('includes/download (7).jpg');
            background-size: cover;
            padding: 7% 0;
            text-align: center;
        }
        .food-search input[type="search"] {
            width: 50%;
            padding: 1%;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
        }

        /* Food Menu Section */
        .food-menu {
            padding: 4% 0;
        }
        .food-menu-box {
            width: 30%;
            margin: 1%;
            padding: 2%;
            float: left;
            background-color: #f0f3f4;
            border-radius: 15px;
            text-align: center;
        }
        .food-menu-img {
            width: 100%;
        }
        .food-menu-desc {
            margin-top: 10px;
        }
        .food-price {
            font-size: 1.2rem;
            margin: 2% 0;
        }

        /* Social Section */
        .social {
            padding: 5% 0;
            text-align: center; /* Center align the content */
        }
        .social ul {
            list-style: none;
            padding: 0; /* Remove padding */
            margin: 0; /* Remove margin */
        }
        .social ul li {
            display: inline-block; /* Use inline-block for centering */
            padding: 0 15px; /* Add horizontal padding */
        }

        /* Footer */
        .footer {
            background: rgba(0, 0, 0, 0.7);
            color: white;
            text-align: center;
            padding: 20px 0;
        }

        /* Responsive Styles */
        @media only screen and (max-width: 768px) {
            .logo {
                width: 50%;
                margin: 5% auto;
                float: none;
            }
            .menu {
                float: none;
                text-align: center;
            }
            .food-menu-box {
                width: 90%;
                margin: 2% auto;
            }
            .food-search input[type="search"] {
                width: 80%;
                margin-bottom: 3%;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar Section Starts Here -->
    <section class="navbar">
        <div class="container">
            <div class="logo">
                <a href="#" title="Logo">
                    <img src="includes/download (4).jpg" alt="Restaurant Logo" class="img-responsive">
                </a>
            </div>

            <div class="menu">
                <ul>
                    <li><a href="categories.html">Categories</a></li>
                    <li><a href="foods.html">Foods</a></li>
                    <li><a href="menu.php">Previous Page</a></li>
                </ul>
            </div>

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Navbar Section Ends Here -->

    <!-- Food Search Section Starts Here -->
    <section class="food-search">
        <div class="container">
            <form action="food-search.html" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>
        </div>
    </section>
    <!-- Food Search Section Ends Here -->

    <!-- Food Menu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Meals Menu</h2>

            <?php
            $select_products = mysqli_query($conn, "SELECT * FROM products");
            if (mysqli_num_rows($select_products) > 0) {
                while ($row = mysqli_fetch_assoc($select_products)) {
            ?>
            <div class="food-menu-box">
                <div class="food-menu-img">
                    <img src="admin/uploaded_img/<?php echo $row['image'];?>" alt="<?php echo $row['FoodName'];?>" class="img-responsive img-curve">
                </div>
                <div class="food-menu-desc">
                    <h4><?php echo $row['FoodName'];?></h4>
                    <p class="food-price"><?php echo $row['Price'];?></p>
                    <p class="food-detail"><?php echo $row['Description'];?></p>
                    <br>
                    <a href="#" class="btn btn-primary">Order Now</a>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>No products available.</p>";
            }
            ?>

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Food Menu Section Ends Here -->

    <!-- Social Section Starts Here -->
    <section class="social">
        <div class="container">
            <ul>
                <li><a href="#"><img src="https://img.icons8.com/fluent/50/000000/facebook-new.png" alt="Facebook"/></a></li>
                <li><a href="#"><img src="https://img.icons8.com/fluent/48/000000/instagram-new.png" alt="Instagram"/></a></li>
                <li><a href="#"><img src="https://img.icons8.com/fluent/48/000000/twitter.png" alt="Twitter"/></a></li>
            </ul>
        </div>
    </section>
    <!-- Social Section Ends Here -->

    <!-- Footer Section Starts Here -->
    <section class="footer">
        <div class="container">
            <p>All rights reserved. Designed By <a href="#">W.A.K.I.Chinthaka</a></p>
        </div>
    </section>
    <!-- Footer Section Ends Here -->

</body>
</html>
