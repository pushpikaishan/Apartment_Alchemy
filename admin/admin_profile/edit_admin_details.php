<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="css/edit_admin_details.css">
    <title>Edit Admin Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>

    <div class="admin-form">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../admin_profile/admin_profile.php"><i class="fas fa-times"></i></a>
            </div>
        <img src="photos/admin-icon.png" alt="User Icon">
        <h2>Edit Admin Details</h2>
        <form method="post" action="">
            <input type="text" placeholder="Enter New Username" name="username" required>
            <input type="password" placeholder="Enter New Password" name="password" required>
            <input type="password" placeholder="Confirm Password" name="passwordcon" required>
            <button type="submit">Submit</button>


                <?php
                    require 'config.php';
                    session_start();
                    $user = $_SESSION['user'];

                    if ($_SERVER['REQUEST_METHOD'] == 'POST'){ // Check if the form is submitted
                        $username = $_POST["username"];
                        $password = $_POST["password"];
                        $passwordcon = $_POST["passwordcon"];

                
                       
                            // Check password match...........
                            if ($password === $passwordcon) {
                                // Update deatials in the database
                                $sql = "UPDATE admin_table SET user_name='$username',password='$password' WHERE email='$user'";
                                if ($con->query($sql)) {
                                    echo "<p style='color:green;'>updated successfully.</p>";
                                    
                                   
                                } else {
                                    echo "<p style='color:red;'>Error: " . $con->error . "</p>";
                                }
                            } else {
                                echo "<p style='color:red;'>Passwords do not match.</p>";
                           }  
                        }               
                ?>

        </form>
    </div>

</body>
</html>
