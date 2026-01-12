<?php
// Database connection (replace with your own connection details)
require 'config.php';

// Fetch all ads from the database
$query = "SELECT id, title, description, title_image FROM apartment_ads";
$result = $con->query($query);

if ($result->num_rows > 0) {
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;'>";

    // Loop through each ad and display it in a grid
    while ($ad = $result->fetch_assoc()) {
        echo "<div style='border: 1px solid #ccc; padding: 15px; border-radius: 10px;'>";

        // Display the title image
        if (!empty($ad['title_image'])) {
            echo "<img src='" . htmlspecialchars($ad['title_image']) . "' alt='Title Image' style='width: 100%; height: auto; border-radius: 10px;'><br><br>";
        } else {
            echo "<img src='placeholder.jpg' alt='No Image Available' style='width: 100%; height: auto; border-radius: 10px;'><br><br>";
        }

        // Display the title
        echo "<h2>" . htmlspecialchars($ad['title']) . "</h2>";

        // Display the description (trim to first 100 characters)
        echo "<p>" . htmlspecialchars(substr($ad['description'], 0, 100)) . "...</p>";

        // Link to view full ad (optional)
        echo "<a href='Spreview.php?id=".$ad['id'] . "' style='color: #007BFF;'>viwe_ad.php</a>";

        echo "</div>";
    }

    echo "</div>";
} else {
    echo "<p>No ads available.</p>";
}

$con->close();
?>
