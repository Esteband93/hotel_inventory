<?php
// Mostrar errores (SOLO para desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Iniciar sesión
session_start();

// Regenerar ID de sesión para evitar session fixation
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}


// Cargar conexión a BD
require_once '../app/config/Database.php';
require_once '../app/config/helpers.php';


// Obtener controlador y método desde la URL
$controller = $_GET['c'] ?? 'auth';
$method     = $_GET['m'] ?? 'login';

// Construir nombre del controlador
$controllerName = ucfirst($controller) . 'Controller';
$controllerPath = "../app/controllers/$controllerName.php";

// Verificar que el controlador exista
if (!file_exists($controllerPath)) {
    die("❌ Controlador no encontrado: $controllerName");
}

// Cargar controlador
require_once $controllerPath;

// Crear instancia del controlador
$controllerObject = new $controllerName();

// Verificar que el método exista
if (!method_exists($controllerObject, $method)) {
    die("❌ Método no encontrado: $method");
}

// Ejecutar método
$controllerObject->$method();
