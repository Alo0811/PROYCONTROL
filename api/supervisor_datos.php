<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

if (file_exists("../config/conexion.php")) {
    include("../config/conexion.php");
} else {
    include("../conexion.php");
}

$resDisp = $conexion->query("SELECT COUNT(*) AS total FROM proyectores WHERE estado = 'Disponible'");
$disponibles = ($resDisp) ? (int)$resDisp->fetch_assoc()['total'] : 0;

$sql = "
SELECT 
    s.id,
    u.nombre AS usuario,
    u.rol,
    u.salon,
    u.carrera,
    u.correo,
    u.credencial,
    s.proyector_id,
    p.nombre AS proyector,
    s.fecha,
    s.hora,
    s.estado
FROM solicitudes s
INNER JOIN usuarios u ON s.usuario_id = u.id
INNER JOIN proyectores p ON s.proyector_id = p.id
ORDER BY FIELD(s.estado, 'Pendiente', 'Aprobada', 'Devuelta', 'Denegada'), s.id DESC
";

$resSol = $conexion->query($sql);
$solicitudes = [];

if ($resSol) {
    while ($fila = $resSol->fetch_assoc()) {
        $solicitudes[] = $fila;
    }
}

echo json_encode([
    "status" => "success",
    "disponibles" => $disponibles,
    "solicitudes" => $solicitudes
]);

$conexion->close();
?>
