<!DOCTYPE html>
<html>
<head>
    <title>Delete Account</title>
    <link rel="stylesheet" href="css/delete_profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    
    <div class="container">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../profile/edit_profile.php"><i class="fas fa-times"></i></a>
            </div>
        <h1>Delete Account</h1>
		<form id="deleteAccout" method="post" action="">
			<input type="text" id="email" placeholder="email" name="email" required>
			<input type="password" id="Password" placeholder="Password" name="Password" required>
			<input type="password" id="Password" placeholder="Confirm Password" name="conPassword" required>
			<button type="submit" class="delete-btn" id="deleteBtn">Delete Account</button>
		</form>

        <script>
        document.getElementById('deleteAccout').addEventListener('submit', function(event) {
            event.preventDefault();
            if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
                this.submit();
            }
        });
        </script>

        <?php
        require 'config.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {  
            $email = $_POST["email"];
            $pass = $_POST["Password"];
            $conpass = $_POST["conPassword"];

            if (empty($email) || empty($pass) || empty($conpass)) {
                echo "<p style='color:red;'>All fields are required.</p>";
            } elseif ($pass !== $conpass) {
                echo "<p style='color:red;'>Passwords do not match.</p>";
            } else {
                // Delete user Acc
                $sql = "DELETE FROM user_details_table WHERE Email='$email' AND password='$pass'";

                if ($con->query($sql)) {
                    echo "<p style='color:green;'>Account deleted successfully.</p>";
                    header("Location: ../Landing_Page.php");
                } else {
                    echo "<p style='color:red;'>Error: " . $con->error . "</p>";
                }
            }
        }
        ?>
        
        <p id="message"></p>
    </div>

</body>
</html>
