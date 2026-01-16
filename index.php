<?php
// index.php - Página principal del Club de Harry Potter
require_once 'config/database.php';

// Obtener conexión
$pdo = getConnection();

// Contar miembros por casa
$sql_casas = "SELECT casa, COUNT(*) as total FROM miembros WHERE estado = 'Activo' GROUP BY casa ORDER BY total DESC";
$stmt_casas = $pdo->query($sql_casas);
$miembros_por_casa = $stmt_casas->fetchAll();

// Contar total de miembros activos
$sql_total = "SELECT COUNT(*) as total FROM miembros WHERE estado = 'Activo'";
$total_miembros = $pdo->query($sql_total)->fetch()['total'];

// Contar eventos próximos
$sql_eventos = "SELECT COUNT(*) as total FROM eventos WHERE estado = 'Proximo' AND fecha >= CURRENT_DATE";
$total_eventos = $pdo->query($sql_eventos)->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club de Harry Potter - Inicio</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">🪄 Club de Harry Potter</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="views/miembros/listar.php">Miembros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="views/eventos/listar.php">Eventos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container mt-5">
        <div class="text-center mb-5">
            <h1 class="display-4">Bienvenido al Club de Harry Potter</h1>
            <p class="lead">Sistema de gestión de miembros y eventos del club</p>
        </div>

        <!-- Estadísticas -->
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <h2 class="display-3 text-primary"><?php echo $total_miembros; ?></h2>
                        <p class="card-text">Miembros Activos</p>
                        <a href="views/miembros/listar.php" class="btn btn-primary">Ver Miembros</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <h2 class="display-3 text-success"><?php echo $total_eventos; ?></h2>
                        <p class="card-text">Eventos Próximos</p>
                        <a href="views/eventos/listar.php" class="btn btn-success">Ver Eventos</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Miembros por Casa -->
        <div class="row">
            <div class="col-12">
                <h3 class="text-center mb-4">Miembros por Casa</h3>
            </div>
            <?php foreach ($miembros_por_casa as $casa): ?>
            <div class="col-md-3 mb-3">
                <div class="card casa-<?php echo strtolower($casa['casa']); ?> shadow">
                    <div class="card-body text-center">
                        <h4><?php echo $casa['casa']; ?></h4>
                        <h2 class="display-4"><?php echo $casa['total']; ?></h2>
                        <p>miembros</p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>