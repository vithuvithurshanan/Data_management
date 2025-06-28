<?php
session_start();  
// Database configuration
$servername = "localhost";
$dbname = "ati_Data";
$username = "root1";
$password = "Vithu0001";

// Site configuration
$site_name = "Data Management";
$conn = new mysqli($servername, $username, $password, $dbname);

?>