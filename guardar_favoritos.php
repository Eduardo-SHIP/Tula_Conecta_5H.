
<?php
header('Content-Type: application/json; charset=utf-8');

$conexion = new mysqli("localhost", "root", "", "Tula_Conecta");

if ($conexion->connect_error) {
    die(json_encode([
        "success" => false,
        "mensaje" => "Error de conexión"
    ]));
}

$conexion->set_charset("utf8mb4");

$datos = json_decode(file_get_contents("php://input"), true);

$nombre_usuario = trim($datos['nombre_usuario'] ?? '');
$nombre_negocio = trim($datos['nombre_negocio'] ?? '');

if ($nombre_usuario === '' || $nombre_negocio === '') {
    echo json_encode([
        "success" => false,
        "mensaje" => "Faltan datos para guardar el favorito."
    ]);
    exit;
}

$sql = "INSERT INTO t4_favoritos
(nombre_usuario, nombre_negocio)
VALUES (?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al preparar la consulta."
    ]);
    exit;
}

$stmt->bind_param("ss", $nombre_usuario, $nombre_negocio);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "mensaje" => "Favorito guardado correctamente.",
        "id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al guardar el favorito."
    ]);
}

$stmt->close();
$conexion->close();
?>
