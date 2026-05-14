<?php
// ==========================================
// ARCHIVO DE CONEXIÓN A LA BASE DE DATOS
// ==========================================

$servidor = "localhost";
$usuario = "root";       // Usuario por defecto en XAMPP
$contrasena = "";        // XAMPP no tiene contraseña por defecto
$base_datos = "willytec_db"; // El nombre de la BD que creamos en phpMyAdmin

// Creamos la conexión usando MySQLi
$conexion = new mysqli($servidor, $usuario, $contrasena, $base_datos);

// Verificamos si hay algún error
if ($conexion->connect_error) {
    // Si falla, detiene todo y muestra el error
    die("Error fatal. No se pudo conectar a la base de datos: " . $conexion->connect_error);
}

// Si llega hasta aquí, la conexión fue un éxito.
// No cerramos la conexión aquí porque registrar.php la va a usar.
?>