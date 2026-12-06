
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
        "mensaje" => "Error de conexión."
    ]));
}

$conexion->set_charset("utf8mb4");

$datos = json_decode(file_get_contents("php://input"), true);

$id_negocio = $datos['id_negocio'] ?? 0;
$nombre_negocio = trim($datos['nombre_negocio'] ?? '');
$descripcion = trim($datos['descripcion'] ?? '');
$precio = $datos['precio'] ?? null;

if (
    !filter_var($id_negocio, FILTER_VALIDATE_INT) ||
    $id_negocio <= 0 ||
    $nombre_negocio === '' ||
    $descripcion === '' ||
    !is_numeric($precio) ||
    $precio < 0
) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Verifica los datos del producto."
    ]);
    exit;
}

$sql = "INSERT INTO t6_productos
(id_negocio, nombre_negocio, descripcion, precio)
VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al preparar la consulta."
    ]);
    exit;
}

$precio = (float)$precio;

$stmt->bind_param(
    "issd",
    $id_negocio,
    $nombre_negocio,
    $descripcion,
    $precio
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "mensaje" => "Producto registrado correctamente.",
        "id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al guardar: " . $stmt->error
    ]);
}

$stmt->close();
$conexion->close();
?>
