<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/Landing_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>Create Ad</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            
            min-height: 100vh;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
            z-index: -1;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        h1 {
            text-align: center;
            margin: 40px 0 60px;
            color:#086b77;
            font-size: 3.5rem;
            font-weight: 800;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
            letter-spacing: -1px;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            color: #0c99a3;
            font-size: 1.5rem;
            margin-top: 30px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0c99a3;
        }

        form {
            max-width: 700px;
            margin: 0 auto 60px;
            padding: 50px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2),
                        0 0 100px rgba(12, 153, 163, 0.3);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: scaleIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s both;
            position: relative;
            overflow: hidden;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        form::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, transparent, #0c99a3, transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        label {
            font-size: 1rem;
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        label:hover {
            color: #0c99a3;
            transform: translateX(5px);
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="url"],
        textarea,
        select {
            width: 100%;
            padding: 14px 16px;
            margin-top: 8px;
            margin-bottom: 25px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8f5f6 100%);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="email"]:focus,
        input[type="url"]:focus,
        textarea:focus,
        select:focus {
            background: white;
            border-color: #0c99a3;
            outline: none;
            box-shadow: 0 0 0 4px rgba(12, 153, 163, 0.15),
                        0 10px 30px rgba(12, 153, 163, 0.3);
            transform: translateY(-3px);
        }

        input[type="text"]::placeholder,
        input[type="number"]::placeholder,
        input[type="email"]::placeholder,
        input[type="url"]::placeholder,
        textarea::placeholder {
            color: #999;
            font-style: italic;
        }

        textarea {
            resize: vertical;
            min-height: 140px;
            font-family: inherit;
        }

        input[type="file"] {
            padding: 12px;
            margin-bottom: 25px;
            background: linear-gradient(135deg, #0c99a315, #08677715);
            border: 2px dashed #0c99a3;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
        }

        input[type="file"]:hover {
            border-color: #086b77;
            background: linear-gradient(135deg, #0c99a325, #08677725);
        }

        input[type="file"]::file-selector-button {
            background: linear-gradient(135deg, #0c99a3 0%, #086b77 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        input[type="file"]::file-selector-button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(12, 153, 163, 0.4);
        }

        /* Radio Buttons */
        .radio-group {
            margin-bottom: 25px;
        }

        .radio-label {
            display: inline-flex;
            align-items: center;
            margin-right: 20px;
            margin-bottom: 10px;
            cursor: pointer;
            font-weight: 500;
        }

        input[type="radio"] {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #0c99a3;
            transition: all 0.3s ease;
        }

        input[type="radio"]:hover {
            transform: scale(1.2);
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #0c99a3 0%, #086b77 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 16px 40px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            box-shadow: 0 10px 30px rgba(12, 153, 163, 0.3);
            position: relative;
            overflow: hidden;
        }

        input[type="submit"]::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        input[type="submit"]:hover::before {
            width: 300px;
            height: 300px;
        }

        input[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 50px rgba(12, 153, 163, 0.4);
        }

        input[type="submit"]:active {
            transform: translateY(-1px);
        }

        /* Messages */
        .error,
        .success {
            text-align: center;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 600;
            animation: popIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            border-left: 5px solid;
            backdrop-filter: blur(10px);
        }

        @keyframes popIn {
            0% {
                opacity: 0;
                transform: scale(0.8) translateY(-20px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .error {
            background: linear-gradient(135deg, rgba(248, 215, 218, 0.9), rgba(245, 198, 203, 0.9));
            color: #721c24;
            border-color: #f5c6cb;
            box-shadow: 0 10px 30px rgba(242, 113, 28, 0.15);
        }

        .success {
            background: linear-gradient(135deg, rgba(212, 237, 218, 0.9), rgba(195, 230, 203, 0.9));
            color: #155724;
            border-color: #c3e6cb;
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.15);
        }

        /* Footer */
        .footer {
            background: #1a1a1a;
            color: white;
            padding: 50px 40px 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-top: 80px;
        }

        .footer h3 {
            color: #0c99a3;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .footer a {
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s ease;
            display: block;
            margin-bottom: 10px;
        }

        .footer a:hover {
            color: #0c99a3;
            padding-left: 5px;
        }

        .footer p {
            color: #999;
            line-height: 1.8;
            margin-bottom: 10px;
        }

        .column .logo img {
            max-width: 150px;
            height: auto;
            transition: transform 0.3s ease;
        }

        .column .logo img:hover {
            transform: scale(1.05);
        }

        #slog {
            font-size: 14px;
            margin: 15px 0;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-icons i {
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .social-icons i:hover {
            color: #0c99a3;
            transform: translateY(-3px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
                margin: 30px 0 40px;
            }

            form {
                padding: 35px;
                margin: 0 auto 40px;
            }

            input[type="text"],
            input[type="number"],
            input[type="email"],
            input[type="url"],
            textarea,
            select {
                padding: 12px 14px;
                font-size: 1rem;
            }

            input[type="submit"] {
                padding: 14px 30px;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 2rem;
                margin: 20px 0 30px;
            }

            form {
                padding: 25px;
                border-radius: 15px;
            }

            input[type="text"],
            input[type="number"],
            input[type="email"],
            input[type="url"],
            textarea,
            select {
                padding: 12px;
                margin-bottom: 20px;
                border-radius: 10px;
                font-size: 16px;
            }

            input[type="submit"] {
                padding: 12px 20px;
                font-size: 0.95rem;
                letter-spacing: 1px;
            }

            label {
                font-size: 0.9rem;
                letter-spacing: 0.5px;
            }

            .radio-label {
                margin-right: 10px;
            }
        }
    </style>
</head>
<body>
    <?php include_once '../Header_Bar.html'; ?>

    <h1>Create an Apartment Ad</h1>

    <form method="POST" enctype="multipart/form-data">
        
        <?php
        // Display messages if they exist
        if (isset($_GET['success'])) {
            echo '<div class="success">✓ Ad successfully submitted!</div>';
        }
        if (isset($_GET['error'])) {
            echo '<div class="error">✗ ' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>

        <label for="look">What are you doing?</label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" value="sell" name="look" required>
                Sell
            </label>
            <label class="radio-label">
                <input type="radio" value="rent" name="look" required>
                Rent
            </label>
        </div>

        <label for="title">Title</label>
        <input type="text" name="title" placeholder="e.g., Beautiful 2BR Apartment" required><br>

        <label for="price">Price</label>
        <input type="text" name="price" placeholder="e.g., 2,500,000" required><br>

        <label for="no_of_beds">Number of Beds</label>
        <input type="number" name="no_of_beds" min="1" required><br>

        <label for="no_of_baths">Number of Baths</label>
        <input type="number" name="no_of_baths" min="1" required><br>

        <label for="apartment_size">Apartment Size (sq ft)</label>
        <input type="number" name="apartment_size" min="1" required><br>

        <label for="Apartment_Status">Apartment Status</label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="Apartment_Status" value="Ready to move in..." required>
                Ready to move in
            </label>
            <label class="radio-label">
                <input type="radio" name="Apartment_Status" value="Pending - in progress" required>
                Pending - in progress
            </label>
            <label class="radio-label">
                <input type="radio" name="Apartment_Status" value="Upcoming (Brand New)" required>
                Upcoming (Brand New)
            </label>
        </div>

        <label for="finishing_state">Finishing State</label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="finishing_state" value="Unfurnished" required>
                Unfurnished
            </label>
            <label class="radio-label">
                <input type="radio" name="finishing_state" value="Semi - Furnished" required>
                Semi - Furnished
            </label>
            <label class="radio-label">
                <input type="radio" name="finishing_state" value="Fully Furnished" required>
                Fully Furnished
            </label>
        </div>

        <label for="description">Description</label>
        <textarea name="description" placeholder="Describe your apartment in detail..." required></textarea><br>

        <label for="address">Address</label>
        <input type="text" name="address" placeholder="Full address of the property" required><br>

        <label for="map">Location Map Link</label>
        <input type="url" name="map" placeholder="Paste Google Maps link" required><br>

        <label for="title_image">Upload Title Image</label>
        <input type="file" name="title_image" accept="image/*" required><br>

        <label for="images">Upload Additional Images (Max 4)</label>
        <input type="file" name="images[]" multiple accept="image/*"><br>

        <h2>Seller Details</h2>

        <label for="seller_name">Seller Name</label>
        <input type="text" name="seller_name" placeholder="Your full name" required><br>

        <label for="email">Email</label>
        <input type="email" name="email" placeholder="your@email.com" required><br>

        <label for="contact_no">Contact Number</label>
        <input type="text" name="contact_no" placeholder="+94 xxx xxx xxxx" required><br>

        <input type="submit" value="Submit Ad">
    </form>

    <?php include_once '../Footer.html'; ?>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Enable error reporting
        error_reporting(E_ALL);
        ini_set('display_errors', 0);

        // Database connection
        require '../profile/config.php';

        // Sanitize and collect form data
        $look = mysqli_real_escape_string($con, $_POST['look'] ?? '');
        $title = mysqli_real_escape_string($con, $_POST['title'] ?? '');
        $price = mysqli_real_escape_string($con, $_POST['price'] ?? '');
        $no_of_beds = (int) ($_POST['no_of_beds'] ?? 0);
        $no_of_baths = (int) ($_POST['no_of_baths'] ?? 0);
        $apartment_size = (int) ($_POST['apartment_size'] ?? 0);
        $apartment_status = mysqli_real_escape_string($con, $_POST['Apartment_Status'] ?? '');
        $finishing_state = mysqli_real_escape_string($con, $_POST['finishing_state'] ?? '');
        $description = mysqli_real_escape_string($con, $_POST['description'] ?? '');
        $address = mysqli_real_escape_string($con, $_POST['address'] ?? '');
        $map = mysqli_real_escape_string($con, $_POST['map'] ?? '');
        $seller_name = mysqli_real_escape_string($con, $_POST['seller_name'] ?? '');
        $email = mysqli_real_escape_string($con, $_POST['email'] ?? '');
        $contact_no = mysqli_real_escape_string($con, $_POST['contact_no'] ?? '');

        // Create upload directory if it doesn't exist
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Validate title image
        if (!isset($_FILES['title_image']) || $_FILES['title_image']['error'] !== 0) {
            header("Location: post_ad.php?error=Title image is required");
            exit();
        }

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024;

        if (!in_array($_FILES['title_image']['type'], $allowed_types)) {
            header("Location: post_ad.php?error=Invalid file type for title image");
            exit();
        }

        if ($_FILES['title_image']['size'] > $max_size) {
            header("Location: post_ad.php?error=Title image exceeds 5MB limit");
            exit();
        }

        // Process Title Image
        $title_image_name = basename($_FILES['title_image']['name']);
        $title_image_name = preg_replace('/[^a-zA-Z0-9._-]/', '', $title_image_name);
        $title_image_path = $upload_dir . uniqid() . "_" . $title_image_name;

        if (!move_uploaded_file($_FILES['title_image']['tmp_name'], $title_image_path)) {
            header("Location: post_ad.php?error=Error uploading title image");
            exit();
        }

        // Process Additional Images
        $image_paths = [];
        if (isset($_FILES['images']['name'][0]) && $_FILES['images']['name'][0] !== '') {
            for ($i = 0; $i < count($_FILES['images']['name']); $i++) {
                if ($i >= 4) break;

                if ($_FILES['images']['error'][$i] === 0) {
                    if (!in_array($_FILES['images']['type'][$i], $allowed_types)) {
                        header("Location: post_ad.php?error=Invalid file type for image " . ($i + 1));
                        exit();
                    }

                    if ($_FILES['images']['size'][$i] > $max_size) {
                        header("Location: post_ad.php?error=Image " . ($i + 1) . " exceeds 5MB limit");
                        exit();
                    }

                    $image_name = basename($_FILES['images']['name'][$i]);
                    $image_name = preg_replace('/[^a-zA-Z0-9._-]/', '', $image_name);
                    $target_file = $upload_dir . uniqid() . "_" . $image_name;

                    if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $target_file)) {
                        $image_paths[] = $target_file;
                    }
                }
            }
        }

        $image_paths_string = implode(",", $image_paths);

        // Prepare and execute query
        $query = "INSERT INTO apartment_ads (look_to, title, price, no_of_beds, no_of_baths, apartment_size, apartment_status, finishing_state, description, address, map, seller_name, email, contact_no, title_image, image_paths) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $con->prepare($query);

        if (!$stmt) {
            header("Location: post_ad.php?error=Database error");
            exit();
        }

        $stmt->bind_param(
            "sssiiissssssssss",
            $look,
            $title,
            $price,
            $no_of_beds,
            $no_of_baths,
            $apartment_size,
            $apartment_status,
            $finishing_state,
            $description,
            $address,
            $map,
            $seller_name,
            $email,
            $contact_no,
            $title_image_path,
            $image_paths_string
        );

        if ($stmt->execute()) {
            header("Location: post_ad.php?success=1");
            exit();
        } else {
            header("Location: post_ad.php?error=Error submitting the ad");
            exit();
        }

        $stmt->close();
        $con->close();
    }
    ?>
</body>
</html>