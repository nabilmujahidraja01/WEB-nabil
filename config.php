<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = ''; // kosong jika XAMPP default
$db   = 'nabil_game_store';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>