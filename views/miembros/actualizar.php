<?php
// views/miembros/actualizar.php - Formulario para actualizar un miembro existente
require_once '../../config/database.php';

// Obtener conexión
$pdo = getConnection();

// Variables para mensajes
$mensaje = '';
$tipo_mensaje = '';

// Verificar que se recibió un ID
if (!isset($_GET['id'])) {
    header('Location: listar.php');
    exit;
}

$id = intval($_GET['id']);

// Procesar formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos del formulario
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $casa = $_POST['casa'];
    $nivel = $_POST['nivel'];
    $puntos = intval($_POST['puntos']);
    $estado = $_POST['estado'];
    
    // Validar que los campos no estén vacíos
    if (empty($nombre) || empty($email) || empty($casa)) {
        $mensaje = 'Por favor completa todos los campos obligatorios.';
        $tipo_mensaje = 'danger';
    } else {
        try {
            // Preparar consulta SQL para actualizar
            $sql = "UPDATE miembros 
                    SET nombre = :nombre, 
                        email = :email, 
                        casa = :casa, 
                        nivel = :nivel, 
                        puntos = :puntos, 
                        estado = :estado 
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            
            // Ejecutar con los datos
            $stmt->execute([
                ':nombre' => $nombre,
                ':email' => $email,
                ':casa' => $casa,
                ':nivel' => $nivel,
                ':puntos' => $puntos,
                ':estado' => $estado,
                ':id' => $id
            ]);
            
            // Redirigir a la lista con mensaje de éxito
            header('Location: listar.php?mensaje=actualizado');
            exit;
            
        } catch (PDOException $e) {
            // Si hay error (por ejemplo, email duplicado)
            if (strpos($e->getMessage(), 'unique') !== false) {
                $mensaje = 'Error: El email ya está registrado por otro miembro.';
            } else {
                $mensaje = 'Error al actualizar el miembro: ' . $e->getMessage();
            }
            $tipo_mensaje = 'danger';
        }
    }
}

// Obtener datos actuales del miembro
$sql = "SELECT * FROM miembros WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$miembro = $stmt->fetch();

// Si no existe el miembro, redirigir
if (!$miembro) {
    header('Location: listar.php?mensaje=no_encontrado');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Miembro - Club Harry Potter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../../index.php">🪄 Club de Harry Potter</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../../index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="listar.php">Miembros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../eventos/listar.php">Eventos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3>✏️ Actualizar Miembro</h3>
                    </div>
                    <div class="card-body">
                        <!-- Mostrar mensaje si existe -->
                        <?php if (!empty($mensaje)): ?>
                        <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show">
                            <?php echo $mensaje; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Formulario -->
                        <form method="POST" action="actualizar.php?id=<?php echo $id; ?>">
                            <div class="mb-3">
                                <label class="form-label">ID del Miembro</label>
                                <input type="text" class="form-control" value="<?php echo $miembro['id']; ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                       required maxlength="100"
                                       value="<?php echo htmlspecialchars($miembro['nombre']); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       required maxlength="100"
                                       value="<?php echo htmlspecialchars($miembro['email']); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="casa" class="form-label">Casa de Hogwarts *</label>
                                <select class="form-select" id="casa" name="casa" required>
                                    <option value="Gryffindor" <?php echo $miembro['casa'] == 'Gryffindor' ? 'selected' : ''; ?>>🦁 Gryffindor</option>
                                    <option value="Slytherin" <?php echo $miembro['casa'] == 'Slytherin' ? 'selected' : ''; ?>>🐍 Slytherin</option>
                                    <option value="Hufflepuff" <?php echo $miembro['casa'] == 'Hufflepuff' ? 'selected' : ''; ?>>🦡 Hufflepuff</option>
                                    <option value="Ravenclaw" <?php echo $miembro['casa'] == 'Ravenclaw' ? 'selected' : ''; ?>>🦅 Ravenclaw</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="nivel" class="form-label">Nivel</label>
                                <select class="form-select" id="nivel" name="nivel">
                                    <option value="Estudiante" <?php echo $miembro['nivel'] == 'Estudiante' ? 'selected' : ''; ?>>Estudiante</option>
                                    <option value="Prefecto" <?php echo $miembro['nivel'] == 'Prefecto' ? 'selected' : ''; ?>>Prefecto</option>
                                    <option value="Premio Anual" <?php echo $miembro['nivel'] == 'Premio Anual' ? 'selected' : ''; ?>>Premio Anual</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="puntos" class="form-label">Puntos</label>
                                <input type="number" class="form-control" id="puntos" name="puntos" 
                                       value="<?php echo $miembro['puntos']; ?>" min="0" max="1000">
                            </div>

                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" name="estado">
                                    <option value="Activo" <?php echo $miembro['estado'] == 'Activo' ? 'selected' : ''; ?>>Activo</option>
                                    <option value="Inactivo" <?php echo $miembro['estado'] == 'Inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Fecha de Ingreso</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo date('d/m/Y', strtotime($miembro['fecha_ingreso'])); ?>" disabled>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="listar.php" class="btn btn-secondary">❌ Cancelar</a>
                                <button type="submit" class="btn btn-warning">💾 Guardar Cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>