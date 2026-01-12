<?php
require 'config.php'; 

session_start();
$user = $_SESSION['user'];
// Image view part

// Fetch user details for pre-filling the form
$detailsql = "SELECT img, Name, Phone, NIC FROM user_details_table WHERE Email = '$user'";
$stmt = $con->prepare($detailsql);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $imagePath = $row['img'];
    $currentName = $row['Name'];
    $currentPhone = $row['Phone'];
    $currentNIC = $row['NIC'];
} else {
    echo "No image found.";
    $currentName = $currentPhone = $currentNIC = '';
}

$stmt->close();
?>
<!DOCTYPE html>
<head>
    <title>Edit Account</title>
    <link rel="stylesheet" type="text/css" href="css/edit_profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php include_once '../Header_Bar.html'; ?>

    <div class="account-container">

        <div class="sidebar">
            <div class="profile-picture">
                <span class="bor"><img src="<?php echo $imagePath; ?>" alt="Profile" class="profile-img" width="200" height="200"></span>
                
                <a href="upload_img.php">
                    <div class="upload-icon">
                        <a href="upload_img.php"><button class="pro-icon"> Upload </button></a>
                    </div>
                </a>
            </div>

            <div class="menu">
                <a href="user_profile.php"> <button class="viwe-btn qqq">Profile Info</button> </a>
                <a href="change_password.php"> <button class="change-pass qqq">Change Password</button> </a>
                <button type="button" class="delete qqq" id="deleteAccountBtn">Delete Account</button>
                <a href="../Log_out.php"><button class="logout-btn">Log Out</button></a>
            </div>
        </div>

        <div class="details">
            <div class="close-btn" style="text-align: right; font-size: 30px;">
                <a href="../profile/user_profile.php"><i class="fas fa-times"></i></a>
            </div>
            <h2>Edit Personal Details</h2>

            <form method="post" action="">
            <label class="name">Name</label>
            <input type="text" id="name" placeholder="Name" name="name" value="<?php echo htmlspecialchars($currentName); ?>">

            <label class="phone">Phone</label>
            <input type="tel" id="phone" placeholder="Phone Number" name="phone" value="<?php echo htmlspecialchars($currentPhone); ?>">

            <label class="nic">NIC</label>
            <input type="text" id="nic" placeholder="NIC" name="nic" value="<?php echo htmlspecialchars($currentNIC); ?>">

            <input type="submit" id="submit" class="submit" value="Save Info">

                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // Check if the form has been submitted
                    $name = $_POST["name"];
                    $phone = $_POST["phone"];
                    $nic = $_POST["nic"];

                    // Profile update part
                    if (empty($name) || empty($phone)) {
                        echo "All fields are required...";
                    } else {
                        $sql = "UPDATE user_details_table SET Name='$name', Phone='$phone', NIC='$nic' WHERE Email='$user'";

                        if ($con->query($sql)) {
                            echo "<p style='color:green;'>Updated Successfully...</p>";
                        } else {
                            echo "<p style='color:red;'>Error: " . $con->error . "</p>";
                        }
                    }
                }
                ?>

            </form>
        </div>
    </div>
        <!-- Delete Account Modal -->
        <div id="deleteModal" class="modal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
            <div style="background:#fff; padding:30px 20px; border-radius:8px; max-width:350px; margin:auto; text-align:center; position:relative;">
                <span id="closeModal" style="position:absolute; top:10px; right:15px; font-size:22px; cursor:pointer;">&times;</span>
                <h3>Confirm Account Deletion</h3>
                <p>Are you sure you want to delete your account? This action cannot be undone.</p>
                <a href="delete_account.php"><button class="delete-btn" style="background:#d9534f; color:#fff; border:none; padding:10px 20px; border-radius:4px; margin-top:10px;">Yes, Delete</button></a>
                <button id="cancelDelete" style="background:#ccc; color:#333; border:none; padding:10px 20px; border-radius:4px; margin-top:10px; margin-left:10px;">Cancel</button>
            </div>
        </div>
        <script>
            document.getElementById('deleteAccountBtn').onclick = function() {
                document.getElementById('deleteModal').style.display = 'flex';
            };
            document.getElementById('closeModal').onclick = function() {
                document.getElementById('deleteModal').style.display = 'none';
            };
            document.getElementById('cancelDelete').onclick = function() {
                document.getElementById('deleteModal').style.display = 'none';
            };
            // Optional: close modal when clicking outside the modal content
            window.onclick = function(event) {
                var modal = document.getElementById('deleteModal');
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            };
        </script>
        <?php include_once '../Footer.html'; ?>
</body>
</html>
