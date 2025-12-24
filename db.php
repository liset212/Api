<?php
$host = "localhost";
$user = "root";
$password = "1234"; // 🔹 contraseña confirmada desde config.inc.php

$dbname = "restaurante_api";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
