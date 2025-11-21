<?php

include_once"header.php";


?>
<style>
        
    body {
        margin: 0;
        font-family: 'Georgia', serif;
        background-color: #1c1c1c; /* Dark background */
        color: white;
    }

    .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 50px;
        height: 100vh;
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
        text-align: center; /* Center align the title */
        color: #ff6b81; /* Color for the title */
    }

    .content p {
        font-size: 1.1em;
        color: #ccc;
        line-height: 1.6;
        margin-top: 20px; /* Space between the title and paragraph */
    }

    .image-container {
        position: relative; /* Changed to relative */
        max-width: 350px;
        margin-left: 50px; /* Space between the content and image */
    }

    .image-container img {
        width: 100%;
        border-radius: 10px; /* Enhanced border radius */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.7); /* Subtle shadow */
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
        .container {
            flex-direction: column; /* Stack elements on smaller screens */
            align-items: center; /* Center align items */
        }
        .content {
            padding: 20px;
            text-align: center; /* Center align text on smaller screens */
        }
        .image-container {
            margin-left: 0; /* Remove left margin on small screens */
            margin-top: 20px; /* Space between content and image */
        }
    }
</style>

    






<h1><center><b> Country Cafe</h1></center></b>

<p><b>**About Us**<br></br>

About Feane - Our Story
At Feane, we believe food is not just about sustenance—it's about experience. Our journey began in 2010, when a small group of food enthusiasts, united by their love for classic burgers and fast, flavorful meals, decided to create a space where anyone could enjoy high-quality fast food with a twist.

The Beginnings
Our founders started with a simple vision: combine the comfort of fast food with fresh, locally sourced ingredients. In a world full of processed meals and artificial flavors, they were determined to create something different. They set up a small burger joint in the heart of the city, offering handcrafted burgers with farm-fresh vegetables and artisan buns, all cooked to order. The word spread quickly, and soon Feane became a local favorite, known for its unique, bold flavors and unforgettable dining experience.

Our Passion for Quality
We believe that great food starts with great ingredients. From the very beginning, we've worked closely with local farmers and suppliers to ensure that only the freshest ingredients make it to your plate. Every burger, every fry, and every side dish is prepared in-house by our passionate chefs who pour their creativity into every bite.

Over the years, our menu has expanded to include not just our famous burgers, but also a wide range of fast-food classics with a gourmet twist—crispy fried chicken, loaded fries, mouth-watering milkshakes, and even plant-based options for our vegan customers. Every dish is made to order with the same care and attention to detail that has been our hallmark since day one.

A Place for Everyone
At Feane, we believe food should be a celebration for everyone. Whether you're dining in with family, catching up with friends over a quick bite, or grabbing a late-night snack, we aim to create a warm, welcoming environment for all. Our team is dedicated to fast, friendly service, ensuring that every visit to Feane is a memorable one.

Our Commitment
While we’ve grown from a humble burger joint into a beloved fast-food restaurant, our values remain the same. We are committed to sustainability, working to reduce our environmental footprint by using eco-friendly packaging and sourcing locally wherever possible. We also believe in giving back to the community that has supported us over the years, regularly donating to local charities and hosting community events.

The Future of Feane
As we continue to expand, one thing remains constant: our passion for creating delicious, affordable, and sustainable food for our customers. Whether you’re visiting us for the first time or you’re one of our many loyal patrons, we promise to keep pushing the boundaries of fast food, serving up exciting new flavors and unforgettable dining experiences.

Join Us on This Journey
From our family to yours, we invite you to pull up a chair, take a bite, and enjoy everything that Feane has to offer. Thank you for being a part of our story—we can’t wait to share many more meals with you.</b></p>




<?php

include_once"footer.php";


?>
