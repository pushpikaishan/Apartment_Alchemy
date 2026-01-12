<?php 
include_once 'config.php';

$sql = "SELECT COUNT(ID) AS total_users FROM user_details_table";
$result = $con->query($sql);
$total_users = $result->fetch_assoc()['total_users'];


$sql = "SELECT COUNT(id) AS total_ads FROM apartment_ads";
$result = $con->query($sql);
$total_ads = $result->fetch_assoc()['total_ads'];

?>
<!DOCTYPE html>
<head>
    <title>Admin Profile</title>
    <link rel="stylesheet" href="Admin_Dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <!-- Main Layout -->

    <div class="sidebar" id="sidebar">
        <h2 id="menu-header">Admin Panel</h2>
        <a href="#"><img src="../pic/iconback.jpg" class="icon"></a>
        <ul class="pages">
            <li><a href="#" class="dashbord">Dash Board</a></li>
            <li><a href="../admin_profile/admin_profile.php" class="profile">Admin Profile</a></li>
            <li><a href="../Update_page/update.php" class="updates">Updates</a></li>
            <li><a href="../ad_manage/viwe_all_ad.php" class="ad_manage">Ad Manage</a></li>
            <li><a href="../user_manage/viwe_all_user.php" class="user_manage">User Manage</a></li>
        </ul>
        </ul>
    </div>
    <div class="container">
        <!-- Sidebar Section -->
        
        <!-- Main Content Section -->
        <section class="main-content">
            
            <!-- Update Options -->
            <div class="update-options">
                <div class="option-card">
                    <i class="fas fa-users">
                    </i>
                    <h3>
                     <?php echo $total_users;?>
                    </h3>
                    <p>
                     Total Users
                    </p>
                </div>
                <div class="option-card">
                    <i class="fas fa-ad">
                    </i>
                    <h3>
                    <?php echo $total_ads;?>
                    </h3>
                    <p>
                     Total ADS
                    </p>
                </div>
                <div class="option-card" id="mid">
                    <i class="fas fa-chart-line">
                    </i>
                    <h3>
                     78%
                     <i class="fas fa-arrow-up">
                     </i>
                    </h3>
                    <p>
                     Feedback Activity
                    </p>
                </div>
                <div class="option-card">
                    <h3>
                        Daily Sales
                       </h3>
                       <div class="pie-chart">
                       </div>
                       <p id="presentage">
                        42%
                       </p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>

