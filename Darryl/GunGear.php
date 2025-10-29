<?php
// about.php
$title = "About Us - GunGear Hub";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="GunGearStyle.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1 class="logo">GunGear Hub</h1>
            <nav class="nav">
                <a href="index.php">Home</a>
                <a href="shop.php">Shop</a>
                <a href="about.php" class="active">About Us</a>
                <a href="contact.php">Contact</a>
            </nav>
        </div>
    </header>

    <section class="about-section">
        <div class="container about-container">

            <h2>🧭 About Us</h2>
            <p>
                Welcome to <strong>GunGear Hub!</strong> 👋<br>
                We’re a group of Information Technology students who developed this website as part of our e-commerce and web development project.
            </p>
            <p>
                GunGear Hub is a sample online store that showcases different types of firearms and accessories — created purely for educational and demonstration purposes. No real products are sold or traded here.
            </p>
            <p>
                Our goal is to apply what we’ve learned in class by building a realistic online shopping platform, improving our technical and design skills, and promoting responsible knowledge about firearms in a digital setting.
            </p>

            <h2>🎯 Our Mission</h2>
            <p>To build an educational e-commerce platform that demonstrates how online shopping systems work while encouraging safe and responsible use of technology.</p>

            <h2>🌟 Our Vision</h2>
            <p>To become a model student project that inspires others to learn, create, and innovate through hands-on experience in web development and digital commerce.</p>

            <h2>👥 Who We Are</h2>
            <p>
                We’re passionate students learning how technology can make buying, selling, and sharing information easier and safer. 
                Through GunGear Hub, we combine creativity, teamwork, and coding skills to develop a functional website that reflects the real-world e-commerce experience.
            </p>

            <h2>⚙️ What We Do</h2>
            <p>
                GunGear Hub serves as a practice e-commerce website where users can:
            </p>
            <ul>
                <li>Explore different gun categories and accessories (for display only)</li>
                <li>Experience how online shopping systems work</li>
                <li>Understand how products, carts, and databases connect behind the scenes</li>
            </ul>
            <p>
                This project helps us gain hands-on experience in web design, database management, and UI/UX development.
            </p>

            <h2>🔒 Disclaimer</h2>
            <p>
                This website is a student project only. All images, descriptions, and products are for educational use. 
                No real firearms, ammunition, or related items are being sold or distributed.
            </p>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> GunGear Hub. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>