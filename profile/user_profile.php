<?php
//include_once("session.php");


session_start();
require_once('config.php'); // Database connection

$user = $_SESSION['user']; //saving nic number caling..


$sql = "SELECT NIC,Name,Email,Phone,img FROM user_details_table WHERE Email = '$user'";


$result = mysqli_query($con, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    // Access data from the row
    $nama=$row['Name'];
    $n = $row['NIC'];
    $mal=$row['Email'];
    $pho= $row['Phone'];
    
}

//image.............viwe......

$stmt = $con->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $imagePath = $row['img'];
} else {
    echo "No image found.";
}

$stmt->close();
$con->close();


?>

<!DOCTYPE html>
<head>
    <title>User Account</title>
    <link rel="stylesheet" type="text/css" href="css/buyer_profile.css">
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

    <div class="account-container">

        <div class="sidebar">
            <div class="profile-picture">
                <img src="<?php echo $imagePath; ?>" alt="Profile Picture" class="profile-img" width="150px" height="150px">
            </div>
            <div class="menu">
                <a href="edit_profile.php"><button class="menu-btn">Edit Details</button></a>
                <a href="saved_item.html"><button class="menu-btn">Saved Add</button></a>
                <a href="../Log_out.php"><button class="logout-btn">Log Out</button></a>
            </div>

            

        </div>

        <div class="details">
            <h2>Account Details</h2>

            <form>
                <label class="name">Name</label>
                <button class="call"><?php echo $nama;?></button>

                <label class="email">Email</label>
                <button class="call"><?php echo $mal;?></button>

                <label class="phone">Phone</label>
                <button class="call"><?php echo $pho;?></button>

                <label class="nic">NIC</label>
               <button class="call"> <?php echo $n;?></button> 
            </form>

        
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
