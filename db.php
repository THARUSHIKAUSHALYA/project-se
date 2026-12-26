

<?php
/*
$host = "sql200.infinityfree.com";
$user = "if0_43778184";
$password = "Smart123fix";
$database = "if0_43778184_smartfix1";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

*/


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smartfix1";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
