<html>
<head>
    <title>Edit User Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image:url("bacground.jpg");
        }

        h2 {
            text-align: center;
            color: #333;
            font-size: 24px;
            position: relative;
            margin-top: 10px;
            color: black;
           align-items: center;
            

        }
        .con{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
           
            position: absolute;
            width: 40%;
        }

        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            position: absolute;
            margin-top: 10px;
            
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .error-message {
            color: red;
            margin-bottom: 10px;
        }

        .success-message {
            color: green;
            margin-bottom: 10px;
        }
        
    </style>
</head>
<body>


<div class="con">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../user_manage/viwe_all_user.php"><i class="fas fa-times"></i></a>
            </div>
<h2>Edit Personal Details</h2>
    <form class="foin" method="post" action="">
        <label class="name">Name</label>
        <input type="text" id="name" placeholder="Name" name="name" required>

        <label class="email">Email</label>
        <input type="email" id="email" placeholder="Email" name="email" required>

        <label class="phone">Phone</label>
        <input type="tel" id="phone" placeholder="Phone Number" name="phone" required>

        <label class="nic">NIC</label>
        <input type="text" id="nic" placeholder="NIC" name="nic" required>

        <label class="password">Password</label>
        <input type="password" id="password" placeholder="Password" name="password" required>

        <input type="submit" id="submit" class="submit" value="Save Info">

        <?php
        
        require 'config.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST["name"];
            $email = $_POST["email"];
            $phone = $_POST["phone"];
            $nic = $_POST["nic"];
            $password = $_POST["password"];

            
            if (empty($name) || empty($email) || empty($phone) || empty($nic) || empty($password)) {
                echo "<p style='color:red;'>All fields are required...</p>";
            } else {
                // Update user details in the database................
                $sql = "UPDATE user_details_table SET Name='$name', Phone='$phone', NIC='$nic', password='$password' WHERE Email='$email'";

                if ($con->query($sql) === TRUE) {
                    echo "<p style='color:green;'>Updated Successfully...</p>";
                } else {
                    echo "<p style='color:red;'>Error: " . $con->error . "</p>";
                }
            }
        }

    
        $con->close();
        ?>
    </form>
</div> 

</body>
</html>
