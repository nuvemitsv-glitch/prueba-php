<?php
// Cargamos la conexión a la base de datos.
require __DIR__ . '/config/database.php';

// Consulta para listar usuarios ordenados por ID descendente.
$sql = 'SELECT id, nombre, email, creado_en FROM usuarios ORDER BY id DESC';
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="container">
        <h1>Listado de usuarios</h1>

        <div class="actions">
            <a class="btn" href="index.php">Inicio</a>
            <a class="btn" href="crear_usuario.php">Agregar usuario</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Fecha de creación</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <?php while ($usuario = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int) $usuario['id']; ?></td>
                            <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['creado_en']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No hay usuarios registrados todavía.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
