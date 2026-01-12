<?php
// Include your database configuration
require 'config.php';

// Fetch all users from the `users` table
$sql = "SELECT * FROM user_details_table";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            
        }
        table {
            border-collapse: collapse;
            width: 80%;
            background-color: #fff;
            margin: 20px 20%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        table, th, td {
            border: 1px solid #dddddd;
            text-align: left;
        }
        th, td {
            padding: 12px;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .btn {
            background-color: green;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 5px; /* Add spacing between buttons */
        }
        .btn:hover {
            background-color: #0056b3; /* Darken button on hover */
        }
        .btn.delete {
            background-color: #dc3545; /* Red for delete */
        }
        .btn.delete:hover {
            background-color: #c82333; /* Darker red on hover */
        }
        h2{
            margin-left: 20%;
            color: white;
        }
        h2{
            margin-left: 20%;
            color: white;
        }

    </style>
</head>
<body>
    <?php include_once 'index_admin.html'?>
<div>
    <h2>List of All Users</h2><br>
</div>


    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone No</th>
                <th>NIC</th>
                <th>Password</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if there are results
            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["ID"] . "</td>
                            <td>" . $row["Name"] . "</td>
                            <td>" . $row["Email"] . "</td>
                            <td>" . $row["Phone"] . "</td>
                            <td>" . $row["NIC"] . "</td>
                            <td>" . $row["password"] . "</td>
                            <td>
                                <a href='edit_user_deatials.php' class='btn' style='color: wite; text-decoration: none;'>Edit</a>
                                <a href='delete_user.php' class='btn delete' style='color: wite; font-weight: bold;'>Delete</a>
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
