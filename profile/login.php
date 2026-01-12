<?php
session_start();
// Simulate user login and session creation
$_SESSION['loggedin'] = true;
$_SESSION['session_token'] = session_id(); // Assign a unique session ID

if(isset($_POST['login'])){
    
    //getting data......

    $email = $_POST['email'];
    $password =$_POST['password'];

    //SQL statement........
    $sql = "SELECT * FROM user_details_table WHERE Email ='$email' && password='$password'";


    //db......
    require('config.php');

    //qury..........
    $qry = mysqli_query($con, $sql) or die ("Login poblem...");
    $count = mysqli_num_rows($qry);

    if($count == 1){
        $_SESSION['user']= $email;
        
        header("Location: user_profile.php");
    }

}

?>





<!DOCTYPE html>
<html>
<head><title>Login</title></head>

<body>

    <form method="post" action="">
        <label for="username">email</label>
        <input type="text" id="username" name="email" placeholder="email" >
        
        <br>

        <label for="email">Password</label>
        <input type="password" id="password" name="password" placeholder="password">

        <br>

        <input type="submit" value="Login" name="login">

    </form>

<body>

</html>