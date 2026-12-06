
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
        "mensaje" => "Error de conexión: " . $conexion->connect_error
    ]));
}

$conexion->set_charset("utf8mb4");

$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {
    echo json_encode([
        "success" => false,
        "mensaje" => "No se recibieron datos."
    ]);
    exit;
}

$nombre = trim($datos['nombre_negocio'] ?? '');
$descripcion = trim($datos['descripcion'] ?? '');
$direccion = trim($datos['direccion'] ?? '');

$calificacion = 5.0;
$precio = 0.00;
$estado = "pendiente";

if (
    empty($nombre) ||
    empty($descripcion) ||
    empty($direccion)
) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Completa todos los campos."
    ]);
    exit;
}

$sql = "INSERT INTO t3_negocios
(nombre_negocio, descripcion, direccion, calificacion, precio, estado)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "sssdds",
    $nombre,
    $descripcion,
    $direccion,
    $calificacion,
    $precio,
    $estado
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "mensaje" => "Negocio registrado correctamente.",
        "id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al registrar: " . $stmt->error
    ]);
}

$stmt->close();
$conexion->close();
?>
