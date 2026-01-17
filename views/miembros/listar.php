<?php
// views/miembros/listar.php - Lista todos los miembros del club
require_once '../../config/database.php';

// Obtener conexión
$pdo = getConnection();
// Mostrar mensajes según parámetros de URL
$mensaje_sistema = '';
$tipo_mensaje_sistema = '';

if (isset($_GET['mensaje'])) {
    switch ($_GET['mensaje']) {
        case 'creado':
            $mensaje_sistema = '✅ Miembro creado exitosamente.';
            $tipo_mensaje_sistema = 'success';
            break;
        case 'actualizado':
            $mensaje_sistema = '✅ Miembro actualizado exitosamente.';
            $tipo_mensaje_sistema = 'success';
            break;
        case 'eliminado':
            $mensaje_sistema = '✅ Miembro eliminado definitivamente.';
            $tipo_mensaje_sistema = 'success';
            break;
        case 'no_encontrado':
            $mensaje_sistema = '❌ El miembro no fue encontrado.';
            $tipo_mensaje_sistema = 'danger';
            break;
        case 'error_eliminar':
            $mensaje_sistema = '❌ Error al eliminar el miembro.';
            $tipo_mensaje_sistema = 'danger';
            break;
    }
}

// Obtener parámetros de búsqueda y filtro (si existen)
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';
$filtro_casa = isset($_GET['casa']) ? $_GET['casa'] : '';
$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : '';

// Construir consulta SQL dinámica según los filtros
$sql = "SELECT * FROM miembros WHERE 1=1";
$params = [];

// Agregar filtro de búsqueda por nombre
if (!empty($busqueda)) {
    $sql .= " AND nombre ILIKE :busqueda";
    $params[':busqueda'] = "%$busqueda%";
}

// Agregar filtro por casa
if (!empty($filtro_casa)) {
    $sql .= " AND casa = :casa";
    $params[':casa'] = $filtro_casa;
}

// Agregar filtro por estado
if (!empty($filtro_estado)) {
    $sql .= " AND estado = :estado";
    $params[':estado'] = $filtro_estado;
}

// Ordenar por fecha de ingreso (más recientes primero)
$sql .= " ORDER BY fecha_ingreso DESC";

// Ejecutar consulta
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$miembros = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Miembros - Club Harry Potter</title>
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
        <!-- Mostrar mensaje del sistema -->
        <?php if (!empty($mensaje_sistema)): ?>
        <div class="alert alert-<?php echo $tipo_mensaje_sistema; ?> alert-dismissible fade show">
            <?php echo $mensaje_sistema; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <div class="row mb-4">
            <div class="col-md-8">
                <h2>📋 Lista de Miembros</h2>
            </div>
            <div class="col-md-4 text-end">
                <a href="crear.php" class="btn btn-success">➕ Nuevo Miembro</a>
            </div>
        </div>

        <!-- Formulario de búsqueda y filtros -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="listar.php" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="busqueda" 
                               placeholder="Buscar por nombre..." 
                               value="<?php echo htmlspecialchars($busqueda); ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="casa">
                            <option value="">Todas las casas</option>
                            <option value="Gryffindor" <?php echo $filtro_casa == 'Gryffindor' ? 'selected' : ''; ?>>Gryffindor</option>
                            <option value="Slytherin" <?php echo $filtro_casa == 'Slytherin' ? 'selected' : ''; ?>>Slytherin</option>
                            <option value="Hufflepuff" <?php echo $filtro_casa == 'Hufflepuff' ? 'selected' : ''; ?>>Hufflepuff</option>
                            <option value="Ravenclaw" <?php echo $filtro_casa == 'Ravenclaw' ? 'selected' : ''; ?>>Ravenclaw</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="estado">
                            <option value="">Todos los estados</option>
                            <option value="Activo" <?php echo $filtro_estado == 'Activo' ? 'selected' : ''; ?>>Activo</option>
                            <option value="Inactivo" <?php echo $filtro_estado == 'Inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">🔍 Buscar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de miembros -->
        <div class="card shadow">
            <div class="card-body">
                <?php if (count($miembros) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Casa</th>
                                <th>Nivel</th>
                                <th>Puntos</th>
                                <th>Fecha Ingreso</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($miembros as $miembro): ?>
                            <tr>
                                <td><?php echo $miembro['id']; ?></td>
                                <td><?php echo htmlspecialchars($miembro['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($miembro['email']); ?></td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?php echo $miembro['casa']; ?>
                                    </span>
                                </td>
                                <td><?php echo $miembro['nivel']; ?></td>
                                <td><strong><?php echo $miembro['puntos']; ?></strong></td>
                                <td><?php echo date('d/m/Y', strtotime($miembro['fecha_ingreso'])); ?></td>
                                <td>
                                    <?php if ($miembro['estado'] == 'Activo'): ?>
                                        <span class="badge bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="actualizar.php?id=<?php echo $miembro['id']; ?>" 
                                       class="btn btn-sm btn-warning">✏️ Actualizar</a>
                                    <a href="eliminar.php?id=<?php echo $miembro['id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('¿Estás seguro de cambiar el estado de este miembro?')">
                                       🗑️ Eliminar
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info text-center">
                    No se encontraron miembros con los criterios seleccionados.
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-3">
            <p class="text-muted">Total de miembros: <strong><?php echo count($miembros); ?></strong></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>