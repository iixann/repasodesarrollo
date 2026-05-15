<?php

// Conexión a la base de datos
// Mysqli: Mediante clases e instancias, o con funciones. SIRVE PARA MOTOR MYSQL SOLAMENTE
// PDO: Se conecta con clases e instancias, sirve para varios motores de SQL.


//Conexion en PDO:

$DSN = "mysql:host=localhost;dbname=prueba;charset=utf8";

$user = "root";
$password = "";

$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Modo de error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Modo de fetch
    PDO::ATTR_EMULATE_PREPARES => false, // Desactivar emulación de prepares
];

try { // Intentamos conectar a la base de datos.
    $pdo = new PDO($DSN, $user, $password, $opciones);
    $sql = "SELECT * FROM proveedores";
    $resultado = $pdo->query($sql);

    while ($row = $resultado->fetch(PDO::FETCH_ASSOC)){
        echo $row['nombre_proveedor'] . "<br>";
    }
} catch (PDOException $e) { // Si existe un error, lo atrapa y lo muestra.
    echo "Error de conexión: " . $e->getMessage();
}
