<?php
$conn = mysqli_connect("localhost", "root", "", "organ_donation_db");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>