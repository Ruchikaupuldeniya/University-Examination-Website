<?php
session_start();    // store the login datas
session_destroy(); // if logout destory data
header('Location: index.php');   
?>
