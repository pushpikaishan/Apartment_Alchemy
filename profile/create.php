<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" type="text/css" href="css/edit_profile.css">
</head>
<body>

    <div class="account-container">

        <div class="sidebar">
            <div class="profile-picture">
                <img src="photos/propic.jpg" alt="Profile" class="profile-img">
                
                <a href="upload_img.html">
                    <div class="upload-icon">
                        <a href="upload_img.php">Upload Profile Picture</a>
                    </div>
                </a>
            </div>

            <div class="menu">
                <div class="usermail"><h6>User_Name</h6></div>
                <a href="buyer_profile.html"> <button class="view-btn">Profile Info</button></a>
                <button class="logout-btn">Log Out</button>
            </div>
        </div>

        <div class="details">
            <h2>Create Account</h2>

            <form method="post" onsubmit="return validateForm()">
                <label class="name">Name</label>
                <input type="text" id="name" placeholder="Name" name="name">

                <label class="email">Email</label>
                <input type="email" id="email" placeholder="Email" name="email">

                <label class="phone">Phone</label>
                <input type="tel" id="phone" placeholder="Phone Number" name="phone">

                <label class="nic">NIC</label>
                <input type="text" id="nic" placeholder="NIC Number" name="nic">

                <label class="password">Password</label>
                <input type="password" id="password" placeholder="Password" name="password">

                <input type="submit" id="submit" class="submit" value="Submit">
            </form>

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
                            echo "<h2>Insert Successful..</h2>";
                        } else {
                            echo "Error: " . $con->error;
                        }

                        $con->close();
                    } else {
                        echo "<h2>Error: Please fill in all fields.</h2>";
                    }
                }
            ?>
        </div>
    </div>

    <script>
        function validateForm() {
            let name = document.getElementById("name").value;
            let email = document.getElementById("email").value;
            let phone = document.getElementById("phone").value;
            let nic = document.getElementById("nic").value;
            let password = document.getElementById("password").value;

            if (name === "" || email === "" || phone === "" || nic === "" || password === "") {
                alert("All fields must be filled out.");
                return false; // Prevent form submission if any field is empty
            }
            return true;
        }
    </script>

</body>
</html>
