<?php
session_start();
if(session_destroy()) // Destroying All Sessions
{
header("Location: policelogin.php"); // Redirecting To Home Page
}
?>