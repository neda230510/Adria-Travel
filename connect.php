<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "adria_travel";

$conn = new mysqli($servername, $username, $password, $dbname);

$conn->set_charset("utf8mb4");

?>