<!DOCTYPE html>
<html>
    <head>
        <title>Forgot Password</title>
        <link rel="stylesheet" href="CSS/Landing_style.css">
        <link rel="stylesheet" href="CSS/Admin_Log_In.css">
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
                <a href="Sign_In_Page.php"><i class="fas fa-times"></i></a>
            </div>
            <h1>Welcome to Apartment Alchemy</h1>
            <div class="options">
                <div class="log_in">Reset your password</div>
            </div>
            <form>
                <div class="log_in_set">
                    <label>Email address <span class="required">required</span></label>
                    <input type="email" required>
                </div>
                <div class="log_in_set">
                    <label>New password</label>
                    <input type="password" required>
                </div>
                <div class="log_in_set">
                    <label>Re-enter new password</label>
                    <input type="password" required>
                </div>
                <div class="log_in_set">
                    <label>Mobile number</label>
                    <input type="tel" required>
                </div>
                <button type="submit" class="btn">Submit</button>
            </form>
        </div>
        <footer class="footer">
            <div class="column">
                <div class="logo">
                    <a href="#"><img alt="Company Logo" height="50" src="Images/Landing/new logo.JPG" width="150"/></a>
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
                        <a href="#">Buy</a>
                    </li>
                    <li>
                        <a href="#">Sell</a>
                    </li>
                    <li>
                        <a href="#">Rent</a>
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
                        <a href="#">News</a>
                    </li>
                    <li>
                        <a href="#">Terms & Conditions</a>
                    </li>
                    <li>
                        <a href="#">Privacy Policy</a>
                    </li>
                </ul>
            </div>
            <div class="column">
                <h3>Support</h3>
                <ul>
                    <li>
                        <a href="#">About us</a>
                    </li>
                    <li>
                        <a href="#">Help center</a>
                    </li>
                    <li>
                        <a href="#">Contact us</a>
                    </li>
                    <li>
                        <a href="#">Advertise</a>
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