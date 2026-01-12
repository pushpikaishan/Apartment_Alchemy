<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .signup-form {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        .signup-form h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .signup-form input[type="text"],
        .signup-form input[type="email"],
        .signup-form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .signup-form input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #5cb85c;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        .signup-form input[type="submit"]:hover {
            background-color: #4cae4c;
        }
    </style>
</head>
<body>

<div class="signup-form">
    <h2>Create Account</h2>
    <form action=" " method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <input type="submit" value="Sign Up">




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
                            echo"<h2>insert Suscessful..</h2>";
                        }else{
                            echo"Error".$con->error;
                        }
    
                        $con->close();

                        // Simple success message (replace with database logic)
                        echo "Sign up successful! Username: $username, Email: $email";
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

</body>
</html>
