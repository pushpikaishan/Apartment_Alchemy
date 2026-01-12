<!DOCTYPE html> 
<html lang="en">
<head>
    <title>Update Page</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Main Layout -->

    <div class="sidebar" id="sidebar">
        <h2 id="menu-header">Admin Panel</h2>
        <a href="../Admin_dash/Admin_Dashboard.php"><img src="../pic/iconback.jpg" class="icon"></a>
        <ul class="pages">
            <li><a href="../Admin_dash/Admin_Dashboard.php" class="dashbord">Dash Board</a></li>
            <li><a href="../admin_profile/admin_profile.php" class="profile">Admin Profile</a></li>
            <li><a href="#" class="updates">Updates</a></li>
            <li><a href="../ad_manage/viwe_all_ad.php" class="ad_manage">Ad Manage</a></li>
            <li><a href="../user_manage/viwe_all_user.php" class="user_manage">User Manage</a></li>
        </ul>
    </div>
    <div class="container">
        
        
        <!-- Main Content Section -->
        <section class="main-content">
            
            <!-- Update Options -->
            <div class="update-options">
                <div class="option-card">
                    <img src="images/TermsandConditions.png" alt="Terms and Conditions">
                    <h3>Update Terms & Conditions</h3>
                </div>
                <div class="option-card">
                    <img src="images/Privacy Policy.png" alt="Privacy Policy">
                    <h3>Update Privacy Policy</h3>
                </div>
                
                
                <div class="option-card">
                    <img src="images/News.png" alt="Icon">
                    <h3>News</h3><br>
                    <a href='../News/insert_news.php' class='btn' style='color: blue; text-decoration: none; font-weight: bold;'>Create</a>
                    <a href='../News/delete_news.php' class='btn delete' style='color: red; font-weight: bold;'>Delete</a>
                </div></a>
                
                <div class="option-card">
                    <img src="images/FAQ.png" alt="Icon">
                    <h3>FAQ</h3><br><br>
                    <a href='/Apartment_Alchemy/FAQ/Enter_FAQ.php' class='btn' style='color: rgb(36, 179, 0); text-decoration: none; font-weight: bold;'>Create</a>
                  </div>
            </div>
        </section>
    </div>
</body>
</html>