<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a News</title>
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
        .upload-form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        .upload-form input[type="text"],
        .upload-form input[type="file"],
        .upload-form input[type="submit"] {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
        }
        #description{
            width: 95%;
        }
    </style>
</head>




<body>
    <div class="upload-form">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../Update_page/update.php"><i class="fas fa-times"></i></a>
            </div>
        <h2>Create a News</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="description">Description:</label>
            <input type="text" id="description" name="description" required><br>
            
            <label for="image">Select Photo:</label>
            <input type="file" id="image" name="image" required>
            
            <input type="submit" name="submit" value="Upload">

                <?php
                    require 'config.php';


                    if (isset($_POST['submit'])) {
                        $description = $con->real_escape_string($_POST['description']);
                        
                        // Image upload directory
                        $target_dir = "uploads/";
                        if (!is_dir($target_dir)) {
                            mkdir($target_dir, 0777, true);  // Create the directory if it doesn't exist
                        }
                        
                        $target_file = $target_dir . basename($_FILES["image"]["name"]);
                        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                        
                        // Check if file is an image
                        $check = getimagesize($_FILES["image"]["tmp_name"]);
                        if ($check !== false) {
                            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                                // Insert record into the database
                                $sql = "INSERT INTO news (description, img) VALUES ('$description', '$target_file')";
                                if ($con->query($sql) === TRUE) {
                                    echo "The file ". htmlspecialchars(basename($_FILES["image"]["name"])). " has been uploaded.";
                                } else {
                                    echo "Error: " . $sql . "<br>" . $con->error;
                                }
                            } else {
                                echo "Sorry, there was an error uploading your file.";
                            }
                        } else {
                            echo "File is not an image.";
                        }
                    }

                    $con->close();
                ?>

        </form>
    </div>

</body>
</html>
