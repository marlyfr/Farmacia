<?php
// Iniciar sesión si aún no ha sido iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Parámetros de conexión
$serverName = "MARLY";  // Cambia esto si tu servidor o instancia es diferente
$connectionOptions = array(
    "Database" => "FarmaciaDB",  // Nombre de tu base de datos
    "Uid" => "francis", // Usuario
    "PWD" => "12345", // Contraseña
    "CharacterSet" => "UTF-8"    // <- Esto asegura que la conexión use UTF-8
);

// Conectar a la base de datos
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));  // Detener si hay un error en la conexión
}
?>