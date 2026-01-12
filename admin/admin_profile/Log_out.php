<?php
session_start();
session_unset();
session_destroy();
header("Location: /Apartment_Alchemy/Sign_In_Page.php");
?>