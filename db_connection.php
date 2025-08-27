<?php


$conn = mysqli_connect("192.168.101.70", "webuser", "", "cd");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
