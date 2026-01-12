<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View News</title>
    <link rel="stylesheet" href="../CSS/Landing_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .news-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 10px;
            width: 400px;
            text-align: center;
        }
        .news-container img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }
        .news-container h3 {
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <header>  <!-- Heade r-->
        <a href="../Home_Page.php"><img id="logo" src="../Images/Landing/new logo.JPG" alt="Logo"></a>
        <navL>
            <a href="../Apartment_ads/catelog.php">Buy</a>
            <a href="../Apartment_ads/post_ad.php">Sell</a>
            <a href="../Apartment_ads/catelog.php">Rent</a>
        </navL>
        <navR>
            <a href="../News/viwe_newes.php">News & Insights</a>
            <a href="../Apartment_ads/post_ad.php">Advertise</a>
            <a href="">Real State Agent</a>
        </navR>
        <nav>
            <a href="../profile/user_profile.php">
            <button class="user_profile">
                <i class="fa-solid fa-user"></i>
                <span class="user_name">Profile</span>
            </button>
            </a>
        </nav>
    </header>

<h1>News and Updates</h1>

<?php
require 'config.php';  // Make sure this is properly configured

// Fetch data from the uploads table
$sql = "SELECT * FROM news ORDER BY id DESC";  // Modify table name and columns if needed
$result = $con->query($sql);

if ($result->num_rows > 0) {
    // Output each row
    while($row = $result->fetch_assoc()) {
        echo '<div class="news-container">';
        echo '<img src="' . $row["img"] . '" alt="News Image">';
        echo '<h3>' . htmlspecialchars($row["description"]) . '</h3>';
        echo '<h6>' . htmlspecialchars($row["date"]) . '</h6>';
        echo '</div>';
    }
} else {
    echo "<p>No news available.</p>";
}

$con->close();
?>
<footer class="footer">
        <div class="column">
            <div class="logo">
                <a href="#"><img alt="Company Logo" height="50" src="../Images/Landing/new logo.JPG" width="150"/></a>
            </div>
            <p id="slog">Find your perfect home,<br> anytime, anywhere.</p>
            <div class="social-icons">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-linkedin"></i>
                <i class="fab fa-youtube"></i>
            </div>
        </div>
        <div class="column">
            <h3>Solution</h3>
            <ul>
                <li>
                    <a href="../Apartment_ads/catelog.php">Buy</a>
                </li>
                <li>
                    <a href="../Apartment_ads/post_ad.php">Sell</a>
                </li>
                <li>
                    <a href="../Apartment_ads/catelog.php">Rent</a>
                </li>
            </ul>
        </div>
        <div class="column">
            <h3>Explore</h3>
            <ul>
                <li>
                    <a href="#">Real state agent</a>
                </li>
                <li>
                    <a href="../News/viwe_newes.php">News</a>
                </li>
                <li>
                    <a href="../tm_&_prive/terms_and_contion.html">Terms & Conditions</a>
                </li>
                <li>
                    <a href="../tm_&_prive/Privacy_Policy.htm">Privacy Policy</a>
                </li>
            </ul>
        </div>
        <div class="column">
            <h3>Support</h3>
            <ul>
                <li>
                    <a href="../About_us/about.html">About us</a>
                </li>
                <li>
                    <a href="../FAQ/FAQ.php">Help center</a>
                </li>
                <li>
                    <a href="../Contact Us/ContactUs.html">Contact us</a>
                </li>
                <li>
                    <a href="../Apartment_ads/post_ad.php">Advertise</a>
                </li>
            </ul>
        </div>
            <div class="column">
                <h3>Contact</h3>
                <p>
                    <i id="btn" class="fas fa-phone"></i>
                    +94-11 765 4321
                </p>
                <p>
                    <i id="btn" class="fas fa-envelope"></i>
                    info@Alchemy.com
                </p>
                <p>
                    <i id="btn" class="fas fa-map-marker-alt"></i>
                    Apartment Alchemy(Pvt) Ltd  No.75, Bagathale Road, Colombo 07, Sri Lanka
                </p>
            </div>
    </footer>
</body>
</html>
