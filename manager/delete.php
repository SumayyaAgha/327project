<?php
include "../connect.php";
include "../session.php";

$pid = $_GET["id"];
$sql = "DELETE FROM products WHERE pid = $pid";

if (mysqli_query($conn, $sql)) {
    header("Location: manager.php");
    exit();
} else {
    echo mysqli_error($conn);
}
?>