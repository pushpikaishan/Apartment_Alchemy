<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete News</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
            background-image:url("bacground.jpg");
        }
        .delete-form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        #ID{
            width: 94%;
        }
        .delete-form input[type="text"],
        .delete-form input[type="submit"] {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
        }
    </style>
</head>

<body>
    
    <div class="delete-form">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../Update_page/update.php"><i class="fas fa-times"></i></a>
            </div>
        <h2>Delete a News</h2>
        <form action="" method="POST">
            <label for="ID">Enter News ID</label>
            <input type="text" id="ID" name="ID" required><br>
            
            <input type="submit" name="submit" value="Delete">

            <?php
                require 'config.php'; // Ensure your config.php sets up $con

                if (isset($_POST['submit'])) {
                    $id = $con->real_escape_string($_POST['ID']); // Sanitize input

                    // Check if connection was successful
                    if ($con->connect_error) {
                        die("Connection failed: " . $con->connect_error);
                    }

                    // Check if the ID exists in the table first (optional)
                    $check_sql = "SELECT * FROM news WHERE id='$id'";
                    $check_result = $con->query($check_sql);

                    if ($check_result->num_rows > 0) {
                        // If the record exists, proceed to delete
                        $sql = "DELETE FROM news WHERE id='$id'";
                        if ($con->query($sql) === TRUE) {
                            echo "<p style='color:green;'>News deleted successfully.</p>";
                        } else {
                            echo "<p style='color:red;'>Error deleting record: " . $con->error . "</p>";
                        }
                    } else {
                        echo "<p style='color:red;'>Error: News with ID $id does not exist.</p>";
                    }
                }

                $con->close();
            ?>
        </form>
    </div>
</body>
</html>
