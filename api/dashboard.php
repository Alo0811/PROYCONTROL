<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

if (file_exists("../config/conexion.php")) {
    include("../config/conexion.php");
} else {
    include("../conexion.php");
}

$usuario_id = isset($_GET['usuario_id']) ? (int)$_GET['usuario_id'] : 0;

// 1. Proyectores disponibles
$resDisp = $conexion->query("SELECT COUNT(*) AS total FROM proyectores WHERE estado = 'Disponible'");
$disponibles = $resDisp ? (int)$resDisp->fetch_assoc()['total'] : 0;

// 2. Solicitudes de este usuario (las más recientes arriba)
$solicitudes = [];
if ($usuario_id > 0) {
    $stmt = $conexion->prepare("SELECT * FROM solicitudes WHERE usuario_id = ? ORDER BY id DESC");
    if ($stmt) {
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($row = $res->fetch_assoc()) {
            $solicitudes[] = [
                "id" => (int)$row['id'],
                "fecha" => $row['fecha'] ?? '---',
                "hora" => $row['hora'] ?? '---',
                "estado" => $row['estado'] ?? 'Pendiente',
                "fecha_devolucion" => $row['fecha_devolucion'] ?? ($row['hora_devolucion'] ?? 'Pendiente')
            ];
        }
        $stmt->close();
    }
}

echo json_encode([
    "status" => "success",
    "disponibles" => $disponibles,
    "solicitudes" => $solicitudes
]);

$conexion->close();
?>
