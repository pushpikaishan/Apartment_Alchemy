<!DOCTYPE html>
<html>
    <head>
        <title>Sign In Page</title>
        <link rel="stylesheet" href="CSS/Landing_style.css">
        <link rel="stylesheet" href="CSS/Sign_In.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <body>
        <header>  <!-- Heade r-->
            <a href="Landing_Page.php"><img id="logo" src="Images/Landing/new logo.JPG" alt="Logo"></a>
            <navL>
                <a href="">Buy</a>
                <a href="">Sell</a>
                <a href="">Rent</a>
            </navL>
            <navR>
                <a href="">News & Insights</a>
                <a href="">Advertise</a>
                <a href="">Real State Agent</a>
            </navR>
        </header>
        <div class="sign_in">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="Landing_Page.php"><i class="fas fa-times"></i></a>
            </div>
            <h1>Welcome to Apartment Alchemy</h1>
            <div class="options">
                <div class="log_in">Sign in</div>
                <a href="Sign_Up_Page.php"><div>New account</div></a>
            </div>
            <form method="post" action="">
                <div class="log_in_set">
                    <label>Email address <span class="required">required</span></label>
                    <input type="email" name="email" required>
                </div>
                <div class="log_in_set">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="forgot_password">
                    <a href="Forgot_Password.php">Forgot your password?</a>
                </div>
                <button type="submit" class="btn">Sign In</button>


                <?php
                    session_start();
                    include 'config.php'; // File for database connection

                    if (isset($_POST['email']) && isset($_POST['password'])) {
                        $email = $_POST['email'];
                        $password = $_POST['password'];

                        // Protect against SQL Injection
                        $email = mysqli_real_escape_string($con, $email);
                        $password = mysqli_real_escape_string($con, $password);

                        // First check if the user is an admin
                        $admin_query = "SELECT * FROM admin_table WHERE email='$email' AND password='$password'";
                        $admin_result = mysqli_query($con, $admin_query);

                        if (mysqli_num_rows($admin_result) == 1) {
                            // User is an admin
                            $_SESSION['user'] = $email;
                            $_SESSION['role'] = 'admin'; // Set admin role
                            header("Location: admin/Admin_dash/Admin_Dashboard.php");
                            echo"you are admin";
                            exit();
                        } else {
                            // If not admin, check users table
                            $user_query = "SELECT * FROM user_details_table WHERE Email='$email' AND password='$password'";
                            $user_result = mysqli_query($con, $user_query);

                            if (mysqli_num_rows($user_result) == 1) {
                                // User found in the users table
                                $_SESSION['user'] = $email;
                                $_SESSION['role'] = 'user'; // Set user role
                                header("Location: Home_Page.php");
                                echo"you are user";
                                exit();
                            } else {
                                // Invalid credentials
                                echo "Invalid email or password.";
                            }
                        }
                    } else {
                        echo "Please enter both email and password.";
                    }
                ?>
            </form>
            <div class="divide">or</div>
            <a href="#" class="social_btn">
                <i class="fab fa-google"></i> Continue with Google
            </a>
            <a href="#" class="social_btn">
                <i class="fab fa-facebook-f"></i> Continue with Facebook
            </a>
            <a href="#" class="social_btn">
                <i class="fab fa-apple"></i> Continue with Apple
            </a>
            <div class="below_part">
                By creating an account you agree to Apartment Alchemy's <a href="#">Terms of Use</a> and <a href="#">Privacy Policy</a>.
            </div>
        </div>
        
    </body>
</html>