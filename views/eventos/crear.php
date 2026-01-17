<?php
// views/eventos/crear.php - Formulario para crear un nuevo evento
require_once '../../config/database.php';

// Variables para mensajes
$mensaje = '';
$tipo_mensaje = '';

// Procesar formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos del formulario
    $nombre = trim($_POST['nombre']);
    $fecha = $_POST['fecha'];
    $descripcion = trim($_POST['descripcion']);
    $casa_organizadora = $_POST['casa_organizadora'];
    $cupos = intval($_POST['cupos']);
    $estado = $_POST['estado'];
    
    // Validar que los campos obligatorios no estén vacíos
    if (empty($nombre) || empty($fecha)) {
        $mensaje = 'Por favor completa todos los campos obligatorios.';
        $tipo_mensaje = 'danger';
    } else {
        try {
            // Obtener conexión
            $pdo = getConnection();
            
            // Preparar consulta SQL para insertar
            $sql = "INSERT INTO eventos (nombre, fecha, descripcion, casa_organizadora, cupos, estado) 
                    VALUES (:nombre, :fecha, :descripcion, :casa_organizadora, :cupos, :estado)";
            
            $stmt = $pdo->prepare($sql);
            
            // Ejecutar con los datos
            $stmt->execute([
                ':nombre' => $nombre,
                ':fecha' => $fecha,
                ':descripcion' => $descripcion,
                ':casa_organizadora' => $casa_organizadora,
                ':cupos' => $cupos,
                ':estado' => $estado
            ]);
            
            // Redirigir a la lista con mensaje de éxito
            header('Location: listar.php?mensaje=creado');
            exit;
            
        } catch (PDOException $e) {
            $mensaje = 'Error al crear el evento: ' . $e->getMessage();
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
    <title>Crear Evento - Club Harry Potter</title>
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
                        <a class="nav-link" href="../miembros/listar.php">Miembros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="listar.php">Eventos</a>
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
                        <h3>➕ Crear Nuevo Evento</h3>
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
                                <label for="nombre" class="form-label">Nombre del Evento *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                       required maxlength="150"
                                       placeholder="Ej: Torneo de Quidditch">
                            </div>

                            <div class="mb-3">
                                <label for="fecha" class="form-label">Fecha del Evento *</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required>
                            </div>

                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" 
                                          rows="4" placeholder="Describe el evento..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="casa_organizadora" class="form-label">Casa Organizadora</label>
                                <select class="form-select" id="casa_organizadora" name="casa_organizadora">
                                    <option value="">Ninguna (evento general)</option>
                                    <option value="Gryffindor">🦁 Gryffindor</option>
                                    <option value="Slytherin">🐍 Slytherin</option>
                                    <option value="Hufflepuff">🦡 Hufflepuff</option>
                                    <option value="Ravenclaw">🦅 Ravenclaw</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="cupos" class="form-label">Cupos Disponibles</label>
                                <input type="number" class="form-control" id="cupos" name="cupos" 
                                       value="50" min="1" max="500">
                                <small class="text-muted">Número máximo de asistentes</small>
                            </div>

                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" name="estado">
                                    <option value="Proximo" selected>Próximo</option>
                                    <option value="Finalizado">Finalizado</option>
                                    <option value="Cancelado">Cancelado</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="listar.php" class="btn btn-secondary">❌ Cancelar</a>
                                <button type="submit" class="btn btn-success">💾 Guardar Evento</button>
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