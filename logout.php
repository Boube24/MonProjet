<?php 
session_start();
$_SESSION=[];
session_destroy();
header("location:acceil.php");
exit();
?>