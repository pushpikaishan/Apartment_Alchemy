<!DOCTYPE html>
<html>
    <head>
        <title>Sign Up Page</title>
        <link rel="stylesheet" href="CSS/Landing_style.css">
        <link rel="stylesheet" href="CSS/Sign_Up.css">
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
        <div class="sign_up">
            <div class="signup-form">
             <a href="Landing_Page.php"><button class="close-button">&times;</button></a>
             <h1>
              Welcome to Apartment Alchemy
             </h1>
             <div class="tabs">
              <a href="Sign_In_Page.php">
               Sign in
              </a>
              <a class="active" href="#">
               New account
              </a>
             </div>
             <form method="post" onsubmit="return validateForm()">
              <input placeholder="Name" type="text" name="name"/>
              <input placeholder="Email address" type="email" name="email"/>
              <input placeholder="Phone number" type="tel" name="phone"/>
              <input placeholder="NIC number" type="text" name="nic"/>
              <input placeholder="Password" type="password" name="password"/>
              <div class="password-requirements">
               <p>
                At least 8 characters
               </p>
               <p>
                Mix of letters and numbers
               </p>
               <p>
                Contains a special character
               </p>
               <p>
                Mix of uppercase and lowercase letters
               </p>
              </div>
              <button type="submit">
               Sign Up
              </button>


              <?php
              require 'config.php';

              if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                  // Server-side validation
                  if (!empty($_POST["name"]) && !empty($_POST["email"]) && !empty($_POST["phone"]) && !empty($_POST["nic"]) && !empty($_POST["password"])) {
                      $name = $_POST["name"];
                      $email = $_POST["email"];
                      $phone = $_POST["phone"];
                      $nic = $_POST["nic"];
                      $password = $_POST["password"];

                      $sql = "INSERT INTO user_details_table (name, email, phone, nic, password) VALUES ('$name','$email','$phone','$nic','$password')";

                      if ($con->query($sql)) {
                          echo "<h3>Insert Successful..</h3>";
                          header("Location: Sign_In_Page.php");
                      } else {
                          echo "Error: " . $con->error;
                      }

                      $con->close();
                  } else {
                      echo "<h3>Error: Please fill in all fields.</h3>";
                  }
              }
          ?>
             </form>
             <p class="terms">
              By creating an account you agree to Apartment Alchemy's
              <a href="#">
               Terms of Use
              </a>
              and
              <a href="#">
               Privacy Policy
              </a>
              .
             </p>
             <div class="social-login">
              <p>
               or connect with
              </p>
              <button>
               <i class="fab fa-google">
               </i>
               Continue with Google
              </button>
              <button>
               <i class="fab fa-facebook">
               </i>
               Continue with Facebook
              </button>
              <button>
               <i class="fab fa-apple">
               </i>
               Continue with Apple
              </button>
             </div>
            </div>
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
        <script src="js/Sign_Up.js"></script>
    </body>
</html>