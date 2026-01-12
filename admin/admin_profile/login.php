<?php
session_start();
// Simulate user login and session creation
$_SESSION['loggedin'] = true;
$_SESSION['session_token'] = session_id(); // Assign a unique session ID

if(isset($_POST['login'])){
    
    //getting data......

    $username = $_POST['username'];
    $password =$_POST['password'];

    //SQL statement........
    $sql = "SELECT * FROM admin_table WHERE user_name='$username' && password='$password'";


    //db......
    require('config.php');

    //qury..........
    $qry = mysqli_query($con, $sql) or die ("Login poblem...");
    $count = mysqli_num_rows($qry);

    if($count == 1){
        $_SESSION['user']= $username;
        
        header("Location: admin_profile.php");
    }

}

?>





<!DOCTYPE html>
<html>
<head><title>Login</title></head>

<body>

    <form method="post" action="">
        <label for="username">user name</label>
        <input type="text" id="username" name="username" placeholder="username" >
        
        <br>

        <label for="pass">Password</label>
        <input type="password" id="password" name="password" placeholder="password">

        <br>

        <input type="submit" value="Login" name="login">

    </form>

<body>

</html>