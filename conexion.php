<?php
// Configuración de la base de datos
$db_host = 'localhost'; 
$db_nombre = 'ferrepacificocom_tareas_ti'; 
$db_usuario = 'ferrepacificocom_tareas_ti'; 
$db_contra = 'otkOk.M@X;IjCXaL'; 

try {
    // Crear la conexión PDO
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_nombre;charset=utf8", $db_usuario, $db_contra);
    
    // Configurar PDO para que lance excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Si falla la conexión, muestra un error
    die("¡Error! No se pudo conectar a la base de datos: " . $e->getMessage());
}
?>