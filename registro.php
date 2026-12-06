
<?php
header('Content-Type: application/json; charset=utf-8');

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "Tula_Conecta");

if ($conexion->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Error al conectar con la base de datos."
    ]);
    exit;
}

$conexion->set_charset("utf8mb4");

// Recibir datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$rol = $_POST['rol'] ?? 'cliente';

// Validar campos
if ($nombre === '' || $email === '' || $password === '') {
    echo json_encode([
        "success" => false,
        "message" => "Todos los campos son obligatorios."
    ]);
    exit;
}

// Validar correo
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "El correo no es válido."
    ]);
    exit;
}

// Validar contraseña
if (strlen($password) < 4 || strlen($password) > 8) {
    echo json_encode([
        "success" => false,
        "message" => "La contraseña debe tener entre 4 y 8 caracteres."
    ]);
    exit;
}

// Validar rol permitido
if (!in_array($rol, ['cliente', 'negociante'], true)) {
    echo json_encode([
        "success" => false,
        "message" => "El rol seleccionado no es válido."
    ]);
    exit;
}

// Comprobar si el correo ya existe
$consulta = $conexion->prepare(
    "SELECT id FROM t1_usuarios WHERE email = ?"
);
$consulta->bind_param("s", $email);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Este correo ya está registrado."
    ]);
    $consulta->close();
    $conexion->close();
    exit;
}

$consulta->close();

// Encriptar contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insertar usuario
$insertar = $conexion->prepare(
    "INSERT INTO t1_usuarios (nombre_usuario, email, password, rol)
     VALUES (?, ?, ?, ?)"
);

$insertar->bind_param(
    "ssss",
    $nombre,
    $email,
    $passwordHash,
    $rol
);

if ($insertar->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "¡Registro exitoso!",
        "user" => [
            "id" => $conexion->insert_id,
            "nombre" => $nombre,
            "email" => $email,
            "rol" => $rol
        ]
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No se pudo registrar el usuario."
    ]);
}

$insertar->close();
$conexion->close();
?>
