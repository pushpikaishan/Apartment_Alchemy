<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="post.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title>Edit Add</title>
</head>
<body>

    <h1>EDIT AD</h1>
    <form action="" method="POST" enctype="multipart/form-data">
            <div class="close-btn" style="text-align: right; font-size: 30px; padding-bottom:20px;">
                <a href="../ad_manage/viwe_all_ad.php"><i class="fas fa-times"></i></a>
            </div>
        <label for="title">Enter AD ID</label><br>
        <input type="text" name="ID" required><br><br>


        
        <label for="look">Look to</label><br>
        Sell<input type="radio" value="sell" name="look" required>
        Rent<input type="radio" value="rent" name="look" required><br><br>


        <label for="title">Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label for="title">Price:</label><br>
        <input type="text" name="price" required><br><br>

        <label for="no_of_beds">Number of Beds:</label><br>
        <input type="number" name="no_of_beds" required><br><br>

        <label for="no_of_baths">Number of Baths:</label><br>
        <input type="number" name="no_of_baths" required><br><br>

        <label for="apartment_size">Apartment Size (sq ft):</label><br>
        <input type="number" name="apartment_size" required><br><br>

        <label for="Apartment_Status">Apartment Status:</label><br>
        <input type="radio" name="Apartment_Status" value="Ready to move in..." required>Ready to move in...
        <input type="radio" name="Apartment_Status" value="Pending - in progress" required>Pending - in progress
        <input type="radio" name="Apartment_Status" value="Upcoming (Brand New)" required>Upcoming (Brand New)<br><br><br>


        <label for="finishing_state">Finishing State:</label><br>
        <input type="radio" name="finishing_state" value="Unfurnished" required>Unfurnished
        <input type="radio" name="finishing_state" value="Semi - Furnished" required>Semi - Furnished
        <input type="radio" name="finishing_state" value="Fully Furnished" required>Fully Furnished<br><br><br>

        <label for="description">Description:</label><br>
        <textarea name="description" rows="5" required></textarea><br><br>

        <label for="address">Address:</label><br>
        <input type="text" name="address" required><br><br>

        <label for="map">Enter your location (link):</label><br>
        <input type="url" name="map"><br><br>

         <!-- Title Image Upload -->
         <label for="title_image">Upload Title Image:</label><br>
         <input type="file" name="title_image" accept="image/*" required><br><br>
 
         <!-- Other 4 Images Upload -->
         <label for="images">Upload Additional Images (Max 4):</label><br>
         <input type="file" name="images[]" multiple accept="image/*"><br><br>

        <h2>Seller Details</h2>
        <label for="seller_name">Seller Name:</label><br>
        <input type="text" name="seller_name" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label for="contact_no">Contact Number:</label><br>
        <input type="text" name="contact_no" required><br><br>

       

        <input type="submit" value="Submit Ad">

        <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Collect form data
                $ad_id = $_POST['ID'];
                $look = $_POST['look'];
                $title = $_POST['title'];
                $price = $_POST['price'];
                $no_of_beds = $_POST['no_of_beds'];
                $no_of_baths = $_POST['no_of_baths'];
                $apartment_size = $_POST['apartment_size'];
                $Apartment_Status = $_POST['Apartment_Status'];
                $finishing_state = $_POST['finishing_state'];
                $description = $_POST['description'];
                $address = $_POST['address'];
                $map = $_POST['map'];
                $seller_name = $_POST['seller_name'];
                $email = $_POST['email'];
                $contact_no = $_POST['contact_no'];

                // Create the upload directory if it doesn't exist
                $upload_dir = "uploads/";
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                // Process Title Image
                $title_image_path = '';
                if (isset($_FILES['title_image']) && $_FILES['title_image']['error'] === 0) {
                    $title_image_name = basename($_FILES['title_image']['name']);
                    $title_image_path = $upload_dir . uniqid() . "_" . $title_image_name;
                    if (move_uploaded_file($_FILES['title_image']['tmp_name'], $title_image_path)) {
                       
                    } else {
                        echo "Error uploading title image.<br>";
                    }
                }

                // Process Additional Images (up to 4)
                $image_paths = [];
                if (isset($_FILES['images'])) {
                    $images = $_FILES['images'];
                    for ($i = 0; $i < count($images['name']); $i++) {
                        if ($i >= 4) break; // Limit to 4 additional images
                        
                        // Get image details
                        $image_name = basename($images['name'][$i]);
                        $target_file = $upload_dir . uniqid() . "_" . $image_name;

                        // Move uploaded file to the target directory
                        if (move_uploaded_file($images['tmp_name'][$i], $target_file)) {
                            $image_paths[] = $target_file;
                        } else {
                            echo "Error uploading image: " . $image_name . "<br>";
                        }
                    }
                }

                // Convert image paths array to a comma-separated string for storage
                $image_paths_string = implode(",", $image_paths);

                // Example: Save form data and images to the database
                // (Assumes a connection to the database is already established)
                require 'config.php';

                $query = "UPDATE apartment_ads SET look_to='$look', title='$title', price='$price', no_of_beds='$no_of_beds', no_of_baths='$no_of_baths', apartment_size='$apartment_size', apartment_status='$Apartment_Status', finishing_state='$finishing_state', description='$description', address='$address', map='$map', seller_name='$seller_name', email='$email', contact_no='$contact_no', title_image='$title_image_path', image_paths='$image_paths_string' WHERE id='$ad_id'";

                // Execute the query
                $result = $con->query($query);

                if ($result) {
                    echo "<p style='color: rgb(36, 179, 0); text-decoration: none; font-weight: bold;'> Ad successfully submitted!<p>";
                } else {
                    echo "Error submitting the ad: " . $con->error;
                }
            }
        ?>
    </form>
</body>
</html>
