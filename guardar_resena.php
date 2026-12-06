
<?php
header('Content-Type: application/json; charset=utf-8');

$conexion = new mysqli(
    "localhost",
    "root",
    "",
    "Tula_Conecta"
);

if ($conexion->connect_error) {
    die(json_encode([
        "success" => false,
        "mensaje" => "Error de conexión a la base de datos."
    ]));
}

$conexion->set_charset("utf8mb4");

$datos = json_decode(file_get_contents("php://input"), true);

$nombre_usuario = trim($datos['nombre_usuario'] ?? '');
$nombre_negocio = trim($datos['nombre_negocio'] ?? '');
$calificacion = $datos['calificacion'] ?? 0;
$comentario = trim($datos['comentario'] ?? '');

if (
    $nombre_usuario === '' ||
    $nombre_negocio === '' ||
    $comentario === '' ||
    !is_numeric($calificacion) ||
    $calificacion < 1 ||
    $calificacion > 5
) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Verifica los datos y la calificación."
    ]);
    exit;
}

$sql = "INSERT INTO t5_reseñas
(nombre_usuario, nombre_negocio, calificacion, comentario)
VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al preparar el registro."
    ]);
    exit;
}

$calificacion = (float)$calificacion;

$stmt->bind_param(
    "ssds",
    $nombre_usuario,
    $nombre_negocio,
    $calificacion,
    $comentario
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "mensaje" => "Reseña guardada correctamente.",
        "id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al guardar la reseña."
    ]);
}

$stmt->close();
$conexion->close();
?>
