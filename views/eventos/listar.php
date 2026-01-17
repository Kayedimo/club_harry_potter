<?php
// views/eventos/listar.php - Lista todos los eventos del club
require_once '../../config/database.php';

// Obtener conexión
$pdo = getConnection();

// Mostrar mensajes según parámetros de URL
$mensaje_sistema = '';
$tipo_mensaje_sistema = '';

if (isset($_GET['mensaje'])) {
    switch ($_GET['mensaje']) {
        case 'creado':
            $mensaje_sistema = '✅ Evento creado exitosamente.';
            $tipo_mensaje_sistema = 'success';
            break;
        case 'actualizado':
            $mensaje_sistema = '✅ Evento actualizado exitosamente.';
            $tipo_mensaje_sistema = 'success';
            break;
        case 'eliminado':
            $mensaje_sistema = '✅ Evento eliminado definitivamente.';
            $tipo_mensaje_sistema = 'success';
            break;
        case 'no_encontrado':
            $mensaje_sistema = '❌ El evento no fue encontrado.';
            $tipo_mensaje_sistema = 'danger';
            break;
        case 'error_eliminar':
            $mensaje_sistema = '❌ Error al eliminar el evento.';
            $tipo_mensaje_sistema = 'danger';
            break;
    }
}

// Obtener parámetros de filtro
$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$filtro_casa = isset($_GET['casa']) ? $_GET['casa'] : '';

// Construir consulta SQL dinámica
$sql = "SELECT * FROM eventos WHERE 1=1";
$params = [];

// Filtro por estado
if (!empty($filtro_estado)) {
    $sql .= " AND estado = :estado";
    $params[':estado'] = $filtro_estado;
}

// Filtro por casa organizadora
if (!empty($filtro_casa)) {
    $sql .= " AND casa_organizadora = :casa";
    $params[':casa'] = $filtro_casa;
}

// Ordenar por fecha (próximos primero)
$sql .= " ORDER BY fecha ASC";

// Ejecutar consulta
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$eventos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Eventos - Club Harry Potter</title>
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
        <!-- Mostrar mensaje del sistema -->
        <?php if (!empty($mensaje_sistema)): ?>
        <div class="alert alert-<?php echo $tipo_mensaje_sistema; ?> alert-dismissible fade show">
            <?php echo $mensaje_sistema; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-8">
                <h2>📅 Lista de Eventos</h2>
            </div>
            <div class="col-md-4 text-end">
                <a href="crear.php" class="btn btn-success">➕ Nuevo Evento</a>
            </div>
        </div>

        <!-- Filtros -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="listar.php" class="row g-3">
                    <div class="col-md-4">
                        <select class="form-select" name="estado">
                            <option value="">Todos los estados</option>
                            <option value="Proximo" <?php echo $filtro_estado == 'Proximo' ? 'selected' : ''; ?>>Próximo</option>
                            <option value="Finalizado" <?php echo $filtro_estado == 'Finalizado' ? 'selected' : ''; ?>>Finalizado</option>
                            <option value="Cancelado" <?php echo $filtro_estado == 'Cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="casa">
                            <option value="">Todas las casas</option>
                            <option value="Gryffindor" <?php echo $filtro_casa == 'Gryffindor' ? 'selected' : ''; ?>>Gryffindor</option>
                            <option value="Slytherin" <?php echo $filtro_casa == 'Slytherin' ? 'selected' : ''; ?>>Slytherin</option>
                            <option value="Hufflepuff" <?php echo $filtro_casa == 'Hufflepuff' ? 'selected' : ''; ?>>Hufflepuff</option>
                            <option value="Ravenclaw" <?php echo $filtro_casa == 'Ravenclaw' ? 'selected' : ''; ?>>Ravenclaw</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">🔍 Filtrar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lista de eventos -->
        <?php if (count($eventos) > 0): ?>
        <div class="row">
            <?php foreach ($eventos as $evento): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><?php echo htmlspecialchars($evento['nombre']); ?></h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            <strong>📅 Fecha:</strong> <?php echo date('d/m/Y', strtotime($evento['fecha'])); ?><br>
                            <strong>🏠 Casa Organizadora:</strong> 
                            <span class="badge bg-info"><?php echo $evento['casa_organizadora']; ?></span><br>
                            <strong>👥 Cupos:</strong> <?php echo $evento['cupos']; ?><br>
                            <strong>📊 Estado:</strong> 
                            <?php if ($evento['estado'] == 'Proximo'): ?>
                                <span class="badge bg-success">Próximo</span>
                            <?php elseif ($evento['estado'] == 'Finalizado'): ?>
                                <span class="badge bg-secondary">Finalizado</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Cancelado</span>
                            <?php endif; ?>
                        </p>
                        <p class="card-text text-muted">
                            <?php echo htmlspecialchars(substr($evento['descripcion'], 0, 100)); ?>...
                        </p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="actualizar.php?id=<?php echo $evento['id']; ?>" 
                           class="btn btn-sm btn-warning">✏️ Actualizar</a>
                        <a href="eliminar.php?id=<?php echo $evento['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Estás seguro de cancelar este evento?')">
                           🗑️ Eliminar
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="alert alert-info text-center">
            No se encontraron eventos con los criterios seleccionados.
        </div>
        <?php endif; ?>

        <div class="mt-3">
            <p class="text-muted">Total de eventos: <strong><?php echo count($eventos); ?></strong></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>