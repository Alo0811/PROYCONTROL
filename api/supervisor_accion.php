<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        echo json_encode(["status" => "error", "message" => "Error PHP: " . $error['message']]);
    }
});

if (file_exists("../config/conexion.php")) {
    include("../config/conexion.php");
} elseif (file_exists("../conexion.php")) {
    include("../conexion.php");
} else {
    echo json_encode(["status" => "error", "message" => "No se encontró conexion.php"]);
    exit();
}

$solicitud_id = isset($_POST['solicitud_id']) ? (int)$_POST['solicitud_id'] : 0;
$accion = trim($_POST['accion'] ?? '');

if ($solicitud_id <= 0 || empty($accion)) {
    echo json_encode(["status" => "error", "message" => "Datos incompletos (id=$solicitud_id, accion=$accion)"]);
    exit();
}

if (strcasecmp($accion, "Eliminar") === 0) {
    $conexion->query("UPDATE proyectores p INNER JOIN solicitudes s ON p.id = s.proyector_id SET p.estado = 'Disponible' WHERE s.id = $solicitud_id");

    $stmt = $conexion->prepare("DELETE FROM solicitudes WHERE id = ?");
    $stmt->bind_param("i", $solicitud_id);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Solicitud eliminada"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al eliminar: " . $stmt->error]);
    }
    $stmt->close();
} else {
    $nuevoEstado = (stripos($accion, "aprob") !== false) ? "Aprobada" : "Denegada";

    $stmt = $conexion->prepare("UPDATE solicitudes SET estado = ? WHERE id = ?");
    $stmt->bind_param("si", $nuevoEstado, $solicitud_id);

    if ($stmt->execute()) {
        if ($nuevoEstado === "Aprobada") {
            $conexion->query("UPDATE proyectores p INNER JOIN solicitudes s ON p.id = s.proyector_id SET p.estado = 'Ocupado' WHERE s.id = $solicitud_id");
        } else {
            $conexion->query("UPDATE proyectores p INNER JOIN solicitudes s ON p.id = s.proyector_id SET p.estado = 'Disponible' WHERE s.id = $solicitud_id");
        }
        echo json_encode(["status" => "success", "message" => "Solicitud $nuevoEstado"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al actualizar: " . $stmt->error]);
    }
    $stmt->close();
}

$conexion->close();
?>
