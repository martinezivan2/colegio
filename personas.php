<?php
// Conexión a la base de datos AlwaysData
$servername = "mysql-axelmtn.alwaysdata.net";
$username   = "axelmtn";
$password   = "axelivan29"; // ← cámbiala por tu contraseña real
$database   = "axelmtn_colegio";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Consulta de datos
$sql = "SELECT id, nombre, apellido, correo, telefono, ciudad, promedio FROM personas";
$result = $conn->query($sql);

// Convertir resultados a array
$personas = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $personas[] = $row;
    }
}

$conn->close();

// Enviar datos como JSON
header('Content-Type: application/json');
echo json_encode($personas);
?>