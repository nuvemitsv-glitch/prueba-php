<?php
// Cargamos conexión y preparamos variables para mensajes.
require __DIR__ . '/config/database.php';

$errores = [];
$mensaje_exito = '';
$nombre = '';
$email = '';

// Si llega un POST, intentamos guardar el usuario.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validaciones básicas de campos vacíos.
    if ($nombre === '') {
        $errores[] = 'El nombre es obligatorio.';
    }

    if ($email === '') {
        $errores[] = 'El email es obligatorio.';
    }

    // Validamos formato básico de email.
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no tiene un formato válido.';
    }

    // Si no hay errores, insertamos usando sentencia preparada.
    if (empty($errores)) {
        $sql = 'INSERT INTO usuarios (nombre, email) VALUES (?, ?)';
        $stmt = $conexion->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('ss', $nombre, $email);

            if ($stmt->execute()) {
                $mensaje_exito = 'Usuario creado correctamente.';
                $nombre = '';
                $email = '';
            } else {
                $errores[] = 'No se pudo guardar el usuario. Intenta nuevamente.';
            }

            $stmt->close();
        } else {
            $errores[] = 'Error al preparar la consulta.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear usuario</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="container">
        <h1>Crear usuario</h1>

        <div class="actions">
            <a class="btn" href="index.php">Inicio</a>
            <a class="btn" href="usuarios.php">Ver usuarios</a>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($mensaje_exito !== ''): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($mensaje_exito); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="crear_usuario.php" class="form-card">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

            <button type="submit" class="btn">Guardar usuario</button>
        </form>
    </main>
</body>
</html>
