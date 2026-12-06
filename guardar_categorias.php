
<?php
header('Content-Type: application/json; charset=utf-8');

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "Tula_Conecta");

if ($conexion->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Error de conexión con la base de datos."
    ]);
    exit;
}

$conexion->set_charset("utf8mb4");

// Recibir datos
$nombre = trim($_POST['nombre'] ?? '');
$slug = trim($_POST['slug'] ?? '');
$icono = trim($_POST['icono'] ?? '');

// Validar campos
if ($nombre === '' || $slug === '' || $icono === '') {
    echo json_encode([
        "success" => false,
        "message" => "Todos los campos son obligatorios."
    ]);
    exit;
}

// Verificar si el nombre o slug ya existen
$consulta = $conexion->prepare(
    "SELECT id FROM t2_categorias WHERE nombre = ? OR slug = ?"
);

$consulta->bind_param("ss", $nombre, $slug);
$consulta->execute();

$resultado = $consulta->get_result();

if ($resultado->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "La categoría o el slug ya existen."
    ]);
    $consulta->close();
    $conexion->close();
    exit;
}

$consulta->close();

// Insertar categoría
$insertar = $conexion->prepare(
    "INSERT INTO t2_categorias (nombre, slug, icono)
     VALUES (?, ?, ?)"
);

$insertar->bind_param("sss", $nombre, $slug, $icono);

if ($insertar->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Categoría registrada correctamente.",
        "id" => $conexion->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al registrar la categoría."
    ]);
}

$insertar->close();
$conexion->close();
?>
