
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Page</title>
    <link rel="stylesheet" href="FAQ.css">
    <link rel="stylesheet" href="../CSS/Landing_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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


    <div class="container">

            <head>
                <h1>Help Center</h1>
                <p>Hi, How Can We Help?</p>
                
                <div id="result"></div>
            </head>

            <div class="faq-container">
                <div class="faq-categories">
                    <h2>Frequently AskedQuestion</h2>
                    <p>Explore our FAQ section for quick answers on financing, availability, and buying process of properties for sale in the World. Discover exciting opportunities at Apartment Alchemy Pvt Ltd. If you can't find what you're looking for, reach out to us for personalized assistance.</p>
                </div>


                <div class="faq-questions">
                    
                <?php
                        require 'config.php';
                        $sql = "SELECT question, answer FROM faq_table";
                        $result = $con->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $question = $row["question"];
                                $answer = $row["answer"];
                                echo "<div class='bro'><div class='item' clas='itemList'>
                                        <button class='question' id='quiz'>$question</button>
                                        <div class='answer'>
                                            <p>$answer</p>
                                        </div>
                                    </div></div>";
                            }
                        }

                        $con->close();
                    ?>
                    

                </div>
            </div>
            
            <foot>
                <button class="contact-us">Contact Us</button>
            </foot>
    </div>
    <script src="FAQ.js"></script>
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
