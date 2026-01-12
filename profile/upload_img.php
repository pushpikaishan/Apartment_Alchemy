<!DOCTYPE html>
<html lang="en">
<head>
    <title>Image Upload</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
            margin: 0;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        input[type="file"] {
            margin-bottom: 10px;
        }
        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #0056b3;
        }
        #message {
            margin-top: 15px;
            font-size: 14px;
        }
        #imageInput {
            background-color: #1f3c5ca4;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
        }
        .nic {
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            width: 80%;
        }
    </style>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../profile/edit_profile.php"><i class="fas fa-times"></i></a>
            </div>
        <h2>Upload Image</h2>
        <input type="file" id="imageInput" name="image" required>
        <button type="submit">Upload Image</button>
        <div id="message"></div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require('config.php');
            session_start();
            $user = $_SESSION['user'];


            // Get email number from the form
            $email = $user;

            // Check if file was uploaded without errors
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                // Directory to save uploaded images
                $uploadDir = 'uploads/';
                
                // Create directory if not exists
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                // Get image details
                $fileTmpPath = $_FILES['image']['tmp_name'];
                $fileName = basename($_FILES['image']['name']);
                $fileSize = $_FILES['image']['size'];
                $fileType = $_FILES['image']['type'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                // Generate a unique name for the uploaded file
                $newFileName = uniqid() . '.' . $fileExtension;
                $uploadFilePath = $uploadDir . $newFileName;

                // Move the uploaded file to the server directory
                if (move_uploaded_file($fileTmpPath, $uploadFilePath)) {
                    // Update image path in the database
                    $sql = "UPDATE user_details_table SET img='$uploadFilePath' WHERE Email ='$email'";

                    if ($con->query($sql) === TRUE) {
                        echo "<div id='message' style='color: green;'>Image uploaded and updated successfully.</div>";
                    } else {
                        echo "<div id='message' style='color: red;'>Error updating record: " . $con->error . "</div>";
                    }
                } else {
                    echo "<div id='message' style='color: red;'>Error moving the uploaded file.</div>";
                }
            } else {
                echo "<div id='message' style='color: red;'>No file uploaded or there was an error uploading the file.</div>";
            }

            // Close the database connection
            $con->close();
        }
        ?>
    </form>
</body>
</html>
