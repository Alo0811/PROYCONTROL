<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

if (file_exists("../config/conexion.php")) {
    include("../config/conexion.php");
} elseif (file_exists("../conexion.php")) {
    include("../conexion.php");
} else {
    echo json_encode(["status" => "error", "message" => "No se encontró conexion.php"]);
    exit();
}

// 1. Contar proyectores disponibles
$resDisp = $conexion->query("SELECT COUNT(*) AS total FROM proyectores WHERE estado = 'Disponible'");
$disponibles = $resDisp ? (int)$resDisp->fetch_assoc()['total'] : 0;

// 2. Traer todas las solicitudes con los datos del usuario y su credencial
$sql = "SELECT 
            s.id,
            u.nombre,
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
        LEFT JOIN proyectores p ON s.proyector_id = p.id
        ORDER BY s.id DESC";

$resultado = $conexion->query($sql);
$solicitudes = [];

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $solicitudes[] = [
            "id" => (int)$fila['id'],
            "usuario" => $fila['nombre'] ?? '',
            "rol" => $fila['rol'] ?? '',
            "salon" => $fila['salon'] ?? '',
            "carrera" => $fila['carrera'] ?? '',
            "correo" => $fila['correo'] ?? '',
            "credencial" => $fila['credencial'] ?? '',
            "proyector_id" => (int)$fila['proyector_id'],
            "proyector" => $fila['proyector'] ?? ('Proyector #' . $fila['proyector_id']),
            "fecha" => $fila['fecha'] ?? '',
            "hora" => $fila['hora'] ?? '',
            "estado" => $fila['estado'] ?? 'Pendiente'
        ];
    }
}

echo json_encode([
    "status" => "success",
    "disponibles" => $disponibles,
    "solicitudes" => $solicitudes
]);

$conexion->close();
?>
