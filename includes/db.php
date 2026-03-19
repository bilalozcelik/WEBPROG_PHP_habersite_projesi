<?php
// Secure and standardized database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "haberler_db";

$db = new mysqli($servername, $username, $password, $database);
if ($db->connect_error) {
    die("Database Connection Failed.");
}
$db->set_charset("utf8");