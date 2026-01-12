<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile Management</title>
    <link rel="stylesheet" href="addNewAdmin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>
    

            <div class="container">
                <div class="sidebar" id="sidebar">
                    <h2 id="menu-header">Admin Panel</h2>
                    <a href="../Admin_dash/Admin_Dashboard.php"><img src="iconback.jpg" class="icon"></a>
                    <ul class="pages">
                        <li><a href="../Admin_dash/Admin_Dashboard.php" class="dashbord">Dash Board</a></li>
                        <li><a href="../admin_profile/admin_profile.php" class="profile">Admin Profile</a></li>
                        <li><a href="../Update_page/update.php" class="updates">Updates</a></li>
                        <li><a href="../ad_manage/viwe_all_ad.php" class="ad_manage">Ad Manage</a></li>
                        <li><a href="../user_manage/viwe_all_user.php" class="user_manage">User Manage</a></li>
                    </ul>
                </div>




            <div class="pa">
                <div class="close-btn" style="text-align: right; font-size: 28px; padding-right: 8px;">
                    <a href="../admin_profile/admin_profile.php"><i class="fas fa-times" style="color: black;"></i></a>
                </div>
                <div class="add-admin">
                    <h2>Add New Admin</h2>
                    <form id="addAdminForm" method="post" action="">
                        <label for="username">Username</label>
                        <input type="text" id="username" placeholder="Username" name="username" required>

                        <label for="email">Email</label>
                        <input type="email" id="email" placeholder="Email" name="email" required>

                        <label for="password">Create New Password</label>
                        <input type="password" id="password" placeholder="Password" name="password" required>

                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" placeholder="Password" name="confirm_password" required>

                        <button type="submit" id="saveButton">Save</button>



                    <?php
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            // Collect and sanitize the input
                            $username = htmlspecialchars(trim($_POST['username']));
                            $email = htmlspecialchars(trim($_POST['email']));
                            $password = htmlspecialchars(trim($_POST['password']));
                            $confirm_password = htmlspecialchars(trim($_POST['confirm_password']));

                            // Check if any field is empty
                            if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
                                
                                // Check if password and confirm password match
                                if ($password === $confirm_password) {

                                    require 'config.php';
                                    
                                    $sql = "INSERT INTO admin_table VALUES (' ','$username','$email','$password')";

                                    if($con->query($sql)){
                                         // Simple success message (replace with database logic)
                                        echo "Sign up successful! Username: $username, Email: $email";
                                    }else{
                                        echo"Error".$con->error;
                                    }
                
                                    $con->close();

                                   
                                } else {
                                    // Passwords do not match
                                    echo "Error: Password and Confirm Password do not match!";
                                }
                            } else {
                                echo "All fields are required!";
                            }
                        }
                    ?>

                    </form>
                </div>

                <div class="admin-list" style="margin-top: 70px;">
                    <h2>Current Admins</h2>
                    <ul id="adminList">
                    
                        
                     <?php
                        require 'config.php';

                        $sql = "SELECT user_name,email FROM admin_table";

                        $result = $con->query($sql);

                        if($result->num_rows>0){
                            while($row=$result->fetch_assoc()){
                               $usern = $row["user_name"];
                               $email = $row["email"];

                              echo"<li class='admin-item'>
                                <span>$usern ($email)</span>
                            <div>
                                <a href='delete_admin.php' class='btn delete' style='color: red; font-weight: bold;'>Delete</a><br>
                            </div> </li>";

                            }
                        }else{
                            echo"no result";
                        }


                    ?>
                     
                    
                        
                </div>
            </div>
        


   <!-- <script src="addNewAdmin.js"></script>-->
</body>
</html>
