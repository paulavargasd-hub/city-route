<title>Conec</title>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "city__route";

// Create connection
$conn = mysqli_connect($servername, $username , $password, $database, 3306);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

//mysqli_close($conn);
?>