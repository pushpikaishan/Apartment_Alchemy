<?php
// Include your database configuration
require 'config.php';

// Fetch all users from the `users` table
$sql = "SELECT * FROM apartment_ads";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All ADS</title>
    <style>
        body {

            background-color: #f4f4f4;
            display: flex;
         
        }
        table {
            border-collapse: collapse;
            width: 80%;
            background-color: #fff;
            margin: 5px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            margin-left: 22%;
            
        }
        table, th, td {
            border: 1px solid #dddddd;
            text-align: left;
        }
        th, td {
            padding: 5px;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .btn {
            background-color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 5px; 
        }
        .btn:hover {
            background-color: #0056b3; 
        }
        .btn.delete {
            background-color: white; 
        }
        .btn.delete:hover {
            background-color: #c82333; 
        }
        .head{
            margin-bottom: auto;
        }
        h2{
            margin-left: 20%;
            color: #f2f2f2;
        }
    </style>
    <?php include_once 'index_admin.html'; ?>
</head>
<body>
<div class="head">
    <h2>List of All ADs</h2><br>
<div>


    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>LOOK</th>
                <th>Title</th>
                <th>Price</th>
                <th>Beds</th>
                <th>Baths</th>
                <th>Apartment size</th>
                <th>Apartment status</th>
                <th>Finishing State</th>
                <th>Description</th>
                <th>Address</th>
                <th>Seller name</th>
                <th>email</th>
                <th>contact_no</th>
                <th>created_at</th>
                <th>Action</th>


            </tr>
        </thead>
        <tbody>
            <?php
            // Check if there are results
            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id"] . "</td>
                            <td>" . $row["look_to"] . "</td>
                            <td>" . $row["title"] . "</td>
                            <td>" . $row["price"] . "</td>
                            <td>" . $row["no_of_beds"] . "</td>
                            <td>" . $row["no_of_baths"] . "</td>
                            <td>" . $row["apartment_size"] . "</td>
                            <td>" . $row["apartment_status"] . "</td>
                            <td>" . $row["finishing_state"] . "</td>
                            <td>" . $row["description"] . "</td>
                            <td>" . $row["address"] . "</td>
                            <td>" . $row["seller_name"] . "</td>
                            <td>" . $row["email"] . "</td>
                            <td>" . $row["contact_no"] . "</td>
                            <td>" . $row["created_at"] . "</td>
                          
                            <td>
                                <a href='edit_ad.php' class='btn' style='color: blue; text-decoration: none;'>Edit</a>
                                <a href='delete_ad.php' class='btn delete' style='color: red; font-weight: bold;'>Delete</a>
                            </td>

                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No users found</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>

<?php
// Close database connection
$con->close();
?>
