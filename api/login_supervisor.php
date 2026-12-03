<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
    exit();
}

$usuario = trim($_POST['usuario'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($usuario === "Supervisor" && $password === "Admin@2026") {
    echo json_encode([
        "status" => "success",
        "message" => "Bienvenido Supervisor",
        "id" => 1,
        "nombre" => "Supervisor",
        "rol" => "Supervisor"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Usuario o contraseña incorrectos"
    ]);
}
?>
