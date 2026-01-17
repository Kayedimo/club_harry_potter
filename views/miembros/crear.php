<?php
// views/miembros/crear.php - Formulario para crear un nuevo miembro
require_once '../../config/database.php';

// Variables para mensajes
$mensaje = '';
$tipo_mensaje = '';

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
            // Obtener conexión
            $pdo = getConnection();
            
            // Preparar consulta SQL para insertar
            $sql = "INSERT INTO miembros (nombre, email, casa, nivel, puntos, estado) 
                    VALUES (:nombre, :email, :casa, :nivel, :puntos, :estado)";
            
            $stmt = $pdo->prepare($sql);
            
            // Ejecutar con los datos
            $stmt->execute([
                ':nombre' => $nombre,
                ':email' => $email,
                ':casa' => $casa,
                ':nivel' => $nivel,
                ':puntos' => $puntos,
                ':estado' => $estado
            ]);
            
            // Redirigir a la lista con mensaje de éxito
            header('Location: listar.php?mensaje=creado');
            exit;
            
        } catch (PDOException $e) {
            // Si hay error (por ejemplo, email duplicado)
            if (strpos($e->getMessage(), 'unique') !== false) {
                $mensaje = 'Error: El email ya está registrado.';
            } else {
                $mensaje = 'Error al crear el miembro: ' . $e->getMessage();
            }
            $tipo_mensaje = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Miembro - Club Harry Potter</title>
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
                    <div class="card-header bg-success text-white">
                        <h3>➕ Crear Nuevo Miembro</h3>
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
                        <form method="POST" action="crear.php">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                       required maxlength="100"
                                       placeholder="Ej: Harry Potter">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       required maxlength="100"
                                       placeholder="ejemplo@hogwarts.com">
                                <small class="text-muted">El email debe ser único</small>
                            </div>

                            <div class="mb-3">
                                <label for="casa" class="form-label">Casa de Hogwarts *</label>
                                <select class="form-select" id="casa" name="casa" required>
                                    <option value="">Selecciona una casa...</option>
                                    <option value="Gryffindor">🦁 Gryffindor</option>
                                    <option value="Slytherin">🐍 Slytherin</option>
                                    <option value="Hufflepuff">🦡 Hufflepuff</option>
                                    <option value="Ravenclaw">🦅 Ravenclaw</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="nivel" class="form-label">Nivel</label>
                                <select class="form-select" id="nivel" name="nivel">
                                    <option value="Estudiante">Estudiante</option>
                                    <option value="Prefecto">Prefecto</option>
                                    <option value="Premio Anual">Premio Anual</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="puntos" class="form-label">Puntos Iniciales</label>
                                <input type="number" class="form-control" id="puntos" name="puntos" 
                                       value="0" min="0" max="1000">
                                <small class="text-muted">Puntos acumulados para su casa</small>
                            </div>

                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" name="estado">
                                    <option value="Activo" selected>Activo</option>
                                    <option value="Inactivo">Inactivo</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="listar.php" class="btn btn-secondary">❌ Cancelar</a>
                                <button type="submit" class="btn btn-success">💾 Guardar Miembro</button>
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


                            