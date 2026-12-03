<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Mexico_City');

if (file_exists("../config/conexion.php")) {
    include("../config/conexion.php");
} elseif (file_exists("../conexion.php")) {
    include("../conexion.php");
} else {
    echo json_encode(["status" => "error", "message" => "No se encontró conexion.php"]);
    exit();
}

$usuario_id = isset($_POST['usuario_id']) ? (int)$_POST['usuario_id'] : 0;

if ($usuario_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Usuario no válido"]);
    exit();
}

// Buscar la solicitud Aprobada más reciente de este usuario que aún no haya sido devuelta
$sqlBuscar = "SELECT id, proyector_id FROM solicitudes 
              WHERE usuario_id = ? 
              AND estado = 'Aprobada' 
              AND (fecha_devolucion IS NULL OR fecha_devolucion = '' OR fecha_devolucion = 'Pendiente')
              ORDER BY id DESC LIMIT 1";

$stmt = $conexion->prepare($sqlBuscar);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$res = $stmt->get_result();

if ($fila = $res->fetch_assoc()) {
    $solicitud_id = (int)$fila['id'];
    $proyector_id = (int)$fila['proyector_id'];
    
    $fechaAhora = date("Y-m-d");
    $horaAhora = date("H:i:s");

    // 1. Marcar como Devuelta y guardar fecha_devolucion y hora_devolucion por separado
    $updSol = $conexion->prepare("UPDATE solicitudes SET estado = 'Devuelta', fecha_devolucion = ?, hora_devolucion = ? WHERE id = ?");
    $updSol->bind_param("ssi", $fechaAhora, $horaAhora, $solicitud_id);
    $updSol->execute();
    $updSol->close();

    // 2. Liberar el proyector para que vuelva a estar Disponible
    if ($proyector_id > 0) {
        $updProy = $conexion->prepare("UPDATE proyectores SET estado = 'Disponible' WHERE id = ?");
        $updProy->bind_param("i", $proyector_id);
        $updProy->execute();
        $updProy->close();
    }

    echo json_encode([
        "status" => "success",
        "message" => "Proyector devuelto correctamente"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No tienes proyectores pendientes por devolver"
    ]);
}

$stmt->close();
$conexion->close();
?>
