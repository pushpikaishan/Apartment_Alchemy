<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            height: 100vh;
            background-image:url("bacground.jpg");
        }
        .delete-form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 40%;
            height: 30%;
            margin-top: 15%;
            background-color: rgba(0, 0, 0, 0.9);
          
        }
        #email{
            width: 94%;
        }
        .delete-form input[type="text"],
        .delete-form input[type="submit"] {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
        }

        
    
        h2{
            color: white;
        }
        label{
            color:white;
        }
        
       
    
    </style>
</head>

<body>

    <div class="delete-form">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../user_manage/viwe_all_user.php"><i class="fas fa-times" style="color: #fff;"></i></a>
            </div>
        <h2>Delete a User</h2>
        <form action="" method="POST">

            <label for="email">Enter User Email</label>
            <input type="text" id="email" name="email" required><br>
            
            <input type="submit" name="submit" value="Delete">

            <?php
                require 'config.php'; // Ensure your config.php sets up $con

                if (isset($_POST['submit'])) {
                    $email = $con->real_escape_string($_POST['email']); // Sanitize input

                    // Check if connection was successful
                    if ($con->connect_error) {
                        die("Connection failed: " . $con->connect_error);
                    }

                    // Check if the email exists in the user_details_table
                    $check_sql = "SELECT * FROM user_details_table WHERE Email='$email'";
                    $check_result = $con->query($check_sql);

                    if ($check_result->num_rows > 0) {
                        // If the record exists, proceed to delete
                        $sql = "DELETE FROM user_details_table WHERE Email='$email'";
                        if ($con->query($sql) === TRUE) {
                            echo "<p style='color:green;'>User deleted successfully.</p>";
                        } else {
                            echo "<p style='color:red;'>Error deleting record: " . $con->error . "</p>";
                        }
                    } else {
                        echo "<p style='color:red;'>Error: User with email $email does not exist.</p>";
                    }
                }

                $con->close();
            ?>
        </form>
        
   
</body>
</html>
