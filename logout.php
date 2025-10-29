<?php
session_start(); // Necesitamos iniciar la sesión para poder destruirla

// Limpiamos todas las variables de sesión
$_SESSION = array();

// Destruimos la sesión
session_destroy();

// Redirigimos al usuario a la página de login
header('Location: login.php');
exit();
?>