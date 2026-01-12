<?php
session_start();
require_once('config.php'); // Database connection

$user = $_SESSION['user']; //saving email caling..


$sql = "SELECT user_name,email FROM admin_table WHERE 	email= '$user'";


$result = mysqli_query($con, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    // Access data from the row
    $username=$row['user_name'];
    $email=$row['email'];
    
    
}
?>


<!DOCTYPE html>
<head>
    <title>Admin Profile</title>
    <link rel="stylesheet" href="css/admin_profile.css">
    <
</head>
<body>

    <!--side bar...........-->
    <div class="sidebar" id="sidebar" style="padding-top: 0;">
        <h2 id="menu-header">Admin Panel</h2>
        <a href="../Admin_dash/Admin_Dashboard.php"><img src="photos/iconback.jpg" class="icon"></a>
        <ul class="pages">
            <li><a href="../Admin_dash/Admin_Dashboard.php" class="dashbord">Dash Board</a></li>
            <li><a href="#" class="profile">Admin Profile</a></li>
            <li><a href="../Update_page/update.php" class="updates">Updates</a></li>
            <li><a href="../ad_manage/viwe_all_ad.php" class="ad_manage">Ad Manage</a></li>
            <li><a href="../user_manage/viwe_all_user.php" class="user_manage">User Manage</a></li>
        </ul>
    </div>



    <div class="container">
        <div class="admin-panel">
            
                <div class="admin-details">
                    <h2>Admin Details</h2>
                    <form>
                        <label for="username">Username</label>
                        <button class="disitem"><?php echo $username;?></button>

                        <label for="email">Email</label>
                        <button class="disitem"><?php echo $email;?></button>
                       

                    

                        <a href="edit_admin_details.php" class="edit">Edit</a>
                        <a href="Log_out.php" class="edit" style="margin-top: 50px; background-color:red;">Log out</a>
                    </form>
                    
                </div>
            
                <div class="login-activity">
                    <h3>Login Activity</h3>
                    <div id="logContainer">
                         <ul id="logList">
       
                        </ul>
                    </div>
                    <!--<button onclick="addLog('Amin loged time')">set your time</button>-->
                    <script src="js/active_log.js"></script>

                </div>
            

            <div class="admin-ico"> 
                <img src="photos/admin-icon.png">
                <a href="../Add_new_admin/addNewAdmin.php"><button class="add-admin">Add New Admin</button></a>
            </div>

            
        </div>
    </div>
</body>
</html>

