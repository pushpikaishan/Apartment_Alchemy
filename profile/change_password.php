<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="css/change_password.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    <div class="container">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../profile/edit_profile.php"><i class="fas fa-times"></i></a>
            </div>
        <h1>Change Password</h1>
        
        <!-- Change Password Form -->
        <div class="change-password-form">
            <form id="changePassword" method="post" action="">
                <label for="email">Email</label>
                <input type="text" id="email" placeholder="email" name="email" required>
                
                <label for="newPassword">New Password</label>
                <input type="password" id="newPassword" placeholder="New Password" name="newpass" required>
                
                <label for="confirmPassword">Confirm New Password</label>
                <input type="password" id="conPassword" placeholder="Confirm New Password" name="conpass" required>
                
                <button type="submit">Change Password</button>

                <?php
                    require 'config.php';
                    session_start();
                    $user = $_SESSION['user'];

                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // Check if the form is submitted
                        $email = $_POST["email"];
                        $newpass = $_POST["newpass"];
                        $conpass = $_POST["conpass"];

                        // Check if NIC matches the logged-in user
                        if ($user === $email) {
                            // Check if the new password and confirm password match
                            if ($newpass === $conpass) {
                                // Update password in the database
                                $sql = "UPDATE user_details_table SET password='$newpass' WHERE Email='$email'";
                                if ($con->query($sql)) {
                                    echo "<p style='color:green;'>Password updated successfully.</p>";
                                } else {
                                    echo "<p style='color:red;'>Error: " . $con->error . "</p>";
                                }
                            } else {
                                echo "<p style='color:red;'>Passwords do not match.</p>";
                            }
                        } else {
                            echo "<p style='color:red;'>Please enter your correct NIC.</p>";
                        }
                    }
                    ?>

            </form>
        </div>

        <!-- Message Container -->
        <div id="message" class="message"></div>
    </div>
</body>
</html>
