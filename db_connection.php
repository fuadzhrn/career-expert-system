<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "project_expert_system"; 

// Koneksi ke MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // echo "Koneksi Berhasil!";
}
?>
