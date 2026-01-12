<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View News</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .news-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 10px;
            width: 400px;
            text-align: center;
        }
        .news-container img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }
        .news-container h3 {
            margin: 10px 0;
        }
    </style>
</head>
<body>

<h1>News and Updates</h1>

<?php
require 'config.php';  // Make sure this is properly configured

// Fetch data from the uploads table
$sql = "SELECT * FROM news ORDER BY id DESC";  // Modify table name and columns if needed
$result = $con->query($sql);

if ($result->num_rows > 0) {
    // Output each row
    while($row = $result->fetch_assoc()) {
        echo '<div class="news-container">';
        echo '<img src="' . $row["img"] . '" alt="News Image">';
        echo '<h3>' . htmlspecialchars($row["description"]) . '</h3>';
        echo '<h6>' . htmlspecialchars($row["date"]) . '</h6>';
        echo '</div>';
    }
} else {
    echo "<p>No news available.</p>";
}

$con->close();
?>

</body>
</html>
