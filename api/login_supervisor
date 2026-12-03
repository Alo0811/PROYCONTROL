<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

if (file_exists("../config/conexion.php")) {
    include("../config/conexion.php");
} else {
    include("../conexion.php");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
    exit();
}

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($usuario) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Ingresa usuario y contraseña"]);
    exit();
}

$stmt = $conexion->prepare("SELECT id, usuario FROM supervisor WHERE usuario = ? AND password = ? LIMIT 1");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Error SQL: " . $conexion->error]);
    exit();
}

$stmt->bind_param("ss", $usuario, $password);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    $sup = $res->fetch_assoc();
    echo json_encode([
        "status" => "success",
        "tipo" => "supervisor",
        "id" => (int)$sup['id'],
        "nombre" => $sup['usuario'],
        "rol" => "Supervisor"
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Usuario o contraseña incorrectos"]);
}

$stmt->close();
$conexion->close();
?>
