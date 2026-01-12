<?php
// Database connection (replace with your own connection details)
require 'config.php';

// Check if 'id' parameter is set
if (isset($_GET['id'])) {
    $ad_id = (int)$_GET['id']; // Cast to an integer for security

    // Fetch ad details from the database
    $query = "SELECT * FROM apartment_ads WHERE id = $ad_id";
    $result = $con->query($query);

    if ($result && $result->num_rows > 0) {
        $ad = $result->fetch_assoc();

        // Display the title image first
        $title = !empty($ad['title']) ? htmlspecialchars($ad['title']) : 'No title available';
        $title_img = !empty($ad['title_image']) ? htmlspecialchars($ad['title_image']) : 'No image available';

        // Display the ad details
        $price = htmlspecialchars($ad['price'] ?? 'N/A');
        $look = htmlspecialchars($ad['look_to'] ?? 'N/A');
        $beds = htmlspecialchars($ad['no_of_beds'] ?? 'N/A');
        $baths = htmlspecialchars($ad['no_of_baths'] ?? 'N/A');
        $size = htmlspecialchars($ad['apartment_size'] ?? 'N/A');
        $status = htmlspecialchars($ad['apartment_status'] ?? 'N/A');
        $finishing = htmlspecialchars($ad['finishing_state'] ?? 'N/A');
        $description = nl2br(htmlspecialchars($ad['description'] ?? 'No description available'));
        $address = htmlspecialchars($ad['address'] ?? 'N/A');
        $map = htmlspecialchars($ad['map'] ?? 'N/A');
        $seller_name = htmlspecialchars($ad['seller_name'] ?? 'N/A');
        $email = htmlspecialchars($ad['email'] ?? 'N/A');
        $contact_no = htmlspecialchars($ad['contact_no'] ?? 'N/A');
        
        $mapurl = "https://www.google.com/maps/embed?pb=$map"; // Replace with actual map link if applicable
    } else {
        echo "<p>Ad not found.</p>";
        exit(); // Stop further execution if no ad is found
    }
} else {
    echo "<p>Invalid request. No ad ID provided.</p>";
    exit(); // Stop further execution if no ad ID is provided
}

$con->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <title>previwe</title>
    <link rel="stylesheet" href="Spreview.css">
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
    <!--<script src="Spreview.js"> </script>-->
    <div class="main-topic">
    <h1><center><?php echo$title;?></center></h1>
    <h3><center>For <?php echo$look?></center></h3>
   </div>

   <div class="cont1st">
    <div class="main-content">
        <!-- Left Side: Main Image -->
        <div class="main_img">
            <img src=<?php echo $title_img;?> alt="main_img" width="100%" height="100%">
        </div>

        <!-- Right Side: Property Box -->
        <div class="property">
            <div class="property-box" style="color: black;">
                <!-- Price and Selection Box -->
                <div class="price-selection-box">
                    <div class="price">
                        <span style="font-size: 28px;"><i style="padding-right: 10px;" class="fa-solid fa-money-bill"></i> <?php echo $price;?> </span>
                        <select id="category-select">
                            <option value="A">LKR</option>
                            <option value="B">USD</option>
                            <option value="C">AED</option>
                            <option value="D">EUR</option>
                        </select>
                    </div>
                </div>

                <!-- Property Details -->
                <div class="fraw">
                    <div class="location" style="font-size: 20px; padding-right: 30px;">
                    <i style="padding-right: 10px;" class="fa-solid fa-location-dot"></i> <?php echo $address?>
                    </div>
                    <div class="square-feet" style="font-size: 20px; padding-right: 30px;">
                    <i style="padding-right: 10px;" class="fa-solid fa-square"></i><?php echo $size?>sq.ft
                    </div>
                </div>

                <div class="sraw">
                    <div class="bed" style="font-size: 20px; padding-right: 30px;">
                    <i style="padding-right: 10px;" class="fa-solid fa-bed"></i> <span><?php echo $beds?></span>
                    </div>
                    <div class="bath" style="font-size: 20px; padding-right: 30px;">
                    <i style="padding-right: 10px;" class="fa-solid fa-bath"></i><span><?php echo $baths?></span>
                    </div>
                </div>
            </div>

            <!-- Property Details Below Property Box -->
            <div class="property-details">
                <div class="tproperty"><h3 style="font-size: 20px;">Property Detalis<br></h3></div>
                <?php echo $description;?>
            </div>
        </div>
    </div>
</div>

<div class="cont2">
    <div class="left-section">
    <!------------------Adding another photos---------->
    
        <!-- Main image gallery aligned to the left -->
        <div class="gallery">
            <!-- First Image -->
             <?php
             if (!empty($ad['image_paths'])) {
                $image_paths = explode(",", $ad['image_paths']);
                foreach ($image_paths as $image) {
                    $sub_photos = htmlspecialchars($image);

                    echo"<div class='image-container'>
                            <div class='image'>
                                <img src=$sub_photos><br> 
                            </div>
                        </div>";
                }
            } else {
                echo "<p>No additional images uploaded.</p>";
            }
             ?>

            <!-- Second Image with Overlay (indicating more images) -->
            <div class="image-container" id="more-images">
                <div class="image">
                    <img src="image/im2.jpg" alt="Image 2">
                    <div class="overlay">+8</div>
                </div>
            </div>
        </div>

    <!-- Hidden gallery (initially hidden) -->
        <div class="slider-gallery" id="slider-gallery">
            <!-- Left arrow -->
            <button class="arrow left-arrow" id="prev">❮</button>
            
            <!-- Images shown in a slider format -->
            <div class="slider-wrapper">
                <img class="slider-image" src="image/im3.jpg" alt="Extra Image 1">
                <img class="slider-image" src="image/im4.jpg" alt="Extra Image 2">
                <img class="slider-image" src="image/p2.jfif" alt="Extra Image 3">
                <img class="slider-image" src="image/p3.jfif" alt="Extra Image 4">
                <img class="slider-image" src="image/p4.jfif" alt="Extra Image 5">
                <img class="slider-image" src="image/p5.jfif" alt="Extra Image 6">
                <img class="slider-image" src="image/p6.jfif" alt="Extra Image 7">
                <img class="slider-image" src="image/P1.jfif" alt="Extra Image 8">
            </div>

            <!-- Right arrow -->
            <button class="arrow right-arrow" id="next">❯</button>
        </div>

    <script src="Spreview.js">
        // JavaScript to toggle the visibility of the slider
        document.getElementById('more-images').addEventListener('click', function () {
            document.getElementById('slider-gallery').classList.toggle('show');
        });

        // Slider functionality
        let currentIndex = 0;
        const images = document.querySelectorAll('.slider-image');
        const totalImages = images.length;

        // Function to update the display of the slider images
        function showImage(index) {
            images.forEach((img, i) => {
                img.style.display = i === index ? 'block' : 'none';
            });
        }

        // Show the first image initially
        showImage(currentIndex);

        // Show the previous image
        document.getElementById('prev').addEventListener('click', function () {
            currentIndex = (currentIndex === 0) ? totalImages - 1 : currentIndex - 1;
            showImage(currentIndex);
        });

        // Show the next image
        document.getElementById('next').addEventListener('click', function () {
            currentIndex = (currentIndex === totalImages - 1) ? 0 : currentIndex + 1;
            showImage(currentIndex);
        });
    </script>

   
       
   
        <!-------------------------------------------------------------------------->
        <div class="property-features" style="margin-top: 120px; background-color: #0c99a3;">
            <h2 style="color: white;">Overview</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="label">Type</div>
                    <div class="value"><?php echo$look;?></div>
                </div>
                <div class="feature-item">
                    <div class="label">Bedrooms</div>
                    <div class="value"><?php echo$beds;?></div>
                </div>
                <div class="feature-item">
                    <div class="label">Bathrooms/WCs</div>
                    <div class="value"><?php echo$baths;?></div>
                </div>
                <div class="feature-item">
                    <div class="label">Floor Area</div>
                    <div class="value"><?php echo $size?> sq.ft.</div>
                </div>
                <div class="feature-item">
                    <div class="label">No. of Floors</div>
                    <div class="value">3</div>
                </div>
                <div class="feature-item">
                    <div class="label">Area of Land</div>
                    <div class="value">3500 perches</div>
                </div>
                <div class="feature-item">
                    <div class="label">Availability</div>
                    <div class="value">Available Now</div>
                </div>
                <div class="feature-item">
                    <div class="label">Contact</div>
                    <div class="value"><?php echo$contact_no?></div>
                </div>
            </div>
        </div>
    </div> 
<!------------contact adverticer-------------------->
    <div class="right-section" style="margin-top: 50px;">
        <div class="contact-advertiser" style="padding-top: 60px; padding-bottom:60px;">
            <h2 style="font-size: 28px;">Contact Advertiser</h2>
            <div class="advertiser-info">
                <img src="image/person.png" alt="Advertiser Image" class="advertiser-image">
                <p class="advertiser-name" style="font-size: 20px;">Julian Spencer</p>
            </div>
            
            <div class="availability-section">
                <p style="font-size: 16px;">Check Availability</p>
                <button class="phone-button">
                    <i class="fa fa-phone"></i> 94-7663... <i class="fa fa-eye"></i>
                </button>
            </div>

            <div class="contact-buttons">
                <button class="whatsapp-button" style="font-size: 16px;">
                    <i style="font-size: 18px;" class="fa-brands fa-whatsapp"></i>Whatsapp
                </button>
                <button class="email-button" style="font-size: 16px;">
                    <i style="font-size: 18px;" class="fa fa-envelope"></i> Email
                </button>
            </div>
        </div>
    </div>
</div>

        
<!------------container 3-------------------->
<div class="cont3">
    <!-- Left Section: Property Features -->
    <div class="property_features2" style="margin-top: 30px;">
        <div class="topic" style="padding-bottom: 20px; padding-top: 20px;">
            <h2>Property Features</h2>
        </div>
        <div class="features-container">
            <div class="feature">
                <i class="fas fa-shield-alt"></i>
                <p>24 HOUR SECURITY</p>
            </div>
            <div class="feature">
                <i class="fas fa-star"></i>
                <p>BRAND NEW</p>
            </div>
            <div class="feature">
                <i class="fas fa-tint"></i>
                <p>HOT WATER</p>
            </div>
            <div class="feature">
                <i class="fas fa-faucet"></i>
                <p>MAINLINE WATER</p>
            </div>
            <div class="feature">
                <i class="fas fa-bolt"></i>
                <p>3 PHASE ELECTRICITY</p>
            </div>
            <div class="feature">
                <i class="fas fa-car"></i>
                <p>GARAGE</p>
            </div>
            <div class="feature">
                <i class="fas fa-toilet"></i>
                <p>ATTACHED TOILETS</p>
            </div>
            <div class="feature">
                <i class="fas fa-door-closed"></i>
                <p>MAID'S ROOM</p>
            </div>
            <div class="feature">
                <i class="fas fa-toilet-paper"></i>
                <p>MAID'S TOILET</p>
            </div>
        </div>
    </div>

    <!-- Right Section: Map -->
    <div class="right-section" style="margin-bottom: 40px;">
        <div class="location">
            
            <iframe src="<?php echo $mapurl;?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>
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