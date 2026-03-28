<?php
// Configuración de base de datos para MAMP local.
$db_host = '127.0.0.1';
$db_port = 8889;
$db_name = 'prueba_app';
$db_user = 'root';
$db_password = 'root';

// Creamos la conexión usando mysqli.
$conexion = new mysqli($db_host, $db_user, $db_password, $db_name, $db_port);

// Si hay error de conexión, mostramos un mensaje claro.
if ($conexion->connect_error) {
    die('Error de conexión a MySQL: ' . $conexion->connect_error);
}

// Definimos codificación para soportar tildes y caracteres especiales.
$conexion->set_charset('utf8mb4');
