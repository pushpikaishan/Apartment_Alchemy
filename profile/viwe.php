<?php
session_start();
require_once('config.php'); // Database connection

$nic = $_SESSION['user']; //saving nic number caling..


$sql = "SELECT NIC,Name,Email,Phone,img FROM user_details_table WHERE NIC = '$nic'";


$result = mysqli_query($con, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    // Access data from the row
    echo "Name: " . $row['Name'] . "<br>";
    echo "NIC: " . $row['NIC'] . "<br>";
    echo "Email: " . $row['Email'] . "<br>";
    echo "Phone: " . $row['Phone'] . "<br>";
    
} else {
    echo "No record found.";
}

//image.............viwe......

$stmt = $con->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $imagePath = $row['img'];
} else {
    echo "No image found.";
}

$stmt->close();
$con->close();

?>


<htnl>
    <head>
        
    </head>
    <body>
    <img src="<?php echo $imagePath; ?>" alt="User Image" width="200" height="200">
    </body>
</htnl>
  