<!DOCTYPE html>
<html>
<head>
    <title>Enter FAQ</title>
    <link rel="stylesheet" href="enter_FAQ.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    <div class="container">
            <div class="close-btn" style="text-align: right; font-size: 26px;">
                <a href="../admin/Update_page/update.php"><i class="fas fa-times"></i></a>
            </div>
        <h1>Enter FAQ</h1>
        
        <div class="Enter-FAQ">
            <form id="FAQ" method="post" action="">
                <label class="Qution">Question</label>
                <input type="text" id="Question" placeholder="Enter Question" name="qution" required>
                
                <label class="answer">Answer</label>
                <textarea class="answer" id="answer" name="answer" rows="4" cols="50" placeholder="Enter Answer" required></textarea>
                
                <button type="submit">Input FAQ</button>
                
                
                <?php
                    require 'config.php';

                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // Check if the form has been submitted....
                        // Retrieve form data....
                        if (isset($_POST["qution"]) && isset($_POST["answer"])) {
                            $qution = $_POST["qution"];
                            $answer = $_POST["answer"];

                            // Insert to quiz and answer....
                            $sql = "INSERT INTO faq_table (question, answer) VALUES ('$qution', '$answer')";

                            if ($con->query($sql)) {
                                echo "<h2>Insert Successful..</h2>";
                            } else {
                                echo "Error: " . $con->error;
                            }

                            $con->close();
                        }
                    }
                ?>

            </form>
        </div>
        
        <!-- Message Container -->
        <div id="message" class="message"></div>
    </div>
</body>
</html>
