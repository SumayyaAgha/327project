<?php 

    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }

    if($_SESSION["loggedin"] != true){
        header("Location: ../login.php");
    }

?>