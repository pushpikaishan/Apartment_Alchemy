<html></html>
 <head>
  <title>
   Apartment Search
  </title>

  <link rel="stylesheet" href="catelog_style.css">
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
    <br><br><br>
    <div class="container">
        <div class="header">
            <nav>
            <a href="../Home_Page.php">
            Home
            </a>
            <a href="../News/viwe_newes.php">
            News &amp; Insights
            </a>
            <a href="#">
            Catalogue
            </a>
            <a href="../About_us/about.html">
            About Us
            </a>
            </nav>
            <a class="post-ad" href="../Apartment_ads/post_ad.php">
            POST AN AD
            </a>
        </div>
        <div class="breadcrumb">
            <a href="../Home_Page.php">
            Home
            </a>
            &gt;
            <a href="../Apartment_ads/catelog.php">
            Catalogue
            </a>
        </div>
        <div class="search-bar">
            <input placeholder="Search for Apartments at Specific Location..." type="text"/>
        </div>
        <div class="filter-section">
            <h2>
            Narrow your Search by Precision Description
            </h2>
            <div class="filters">
                <button>
                    <i class="fas fa-sliders-h">
                    </i>
                    Filter
                </button>
                <select>
                    <option>
                    Type
                    </option>
                    <option>
                    City Living
                    </option>
                    <option>
                    Leisure Living
                    </option>
                    <option>
                    Luxury Living
                    </option>
                </select>
                <select>
                    <option>
                    Beds
                    </option>
                    <option>
                    1
                    </option>
                    <option>
                    2
                    </option>
                    <option>
                    3
                    </option>
                    <option>
                    4
                    </option>
                    </select>
                <select>
                    <option>
                    Baths
                    </option>
                    <option>
                    1
                    </option>
                    <option>
                    2
                    </option>
                    <option>
                    3
                    </option>
                    <option>
                    4
                    </option>
                    <option>
                    5
                    </option>
                </select>
            </div>
        </div>
        <?php
        // Database connection (replace with your own connection details)
        require 'config.php';
        
        // Fetch all ads from the database
        $query = "SELECT id, title, description, title_image FROM apartment_ads";
        $result = $con->query($query);
        
        if ($result->num_rows > 0) {
            echo "<div style='display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;'>";
        
            // Loop through each ad and display it in a grid
            while ($ad = $result->fetch_assoc()) {
                echo "<div style='border: 1px solid #ccc; padding: 15px; border-radius: 10px;'>";
        
                // Display the title image
                if (!empty($ad['title_image'])) {
                    echo "<img src='" . htmlspecialchars($ad['title_image']) . "' alt='Title Image' style='width: 100%; height: auto; border-radius: 10px;'><br><br>";
                } else {
                    echo "<img src='placeholder.jpg' alt='No Image Available' style='width: 100%; height: auto; border-radius: 10px;'><br><br>";
                }
        
                // Display the title
                echo "<h2>" . htmlspecialchars($ad['title']) . "</h2>";
        
                // Display the description (trim to first 100 characters)
                echo "<p>" . htmlspecialchars(substr($ad['description'], 0, 100)) . "...</p>";
        
                // Link to view full ad (optional)
                echo "<a href='Spreview.php?id=".$ad['id'] . "' style='color: #007BFF;'>viwe_ad.php</a>";
        
                echo "</div>";
            }
        
            echo "</div>";
        } else {
            echo "<p>No ads available.</p>";
        }
        
        $con->close();
        ?>

   
        <div class="support">
            <a href="../Contact Us/ContactUs.html">
            CUSTOMER / TECH SUPPORT
            <i class="fas fa-user-circle" style="margin-left: auto; margin-right: 0; font-size: 30px;">
            </i>
            </a>
        </div>
    </div>
   <br><br><br>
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