<?php

$conn = mysqli_connect("localhost", "root", "", "bean_theory");

if(!$conn){
    die("Connection failed..".mysqli_connect_error($conn));
}

?>