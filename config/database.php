<?php
// config/database.php
// Archivo de conexión a PostgreSQL en Render

// Datos de conexión - REEMPLAZA con tus datos de Render
define('DB_HOST', 'dpg-d5kh687gi27c739rg1p0-a.frankfurt-postgres.render.com');
define('DB_PORT', '5432');
define('DB_NAME', 'clubharrypotter');
define('DB_USER', 'kaye');
define('DB_PASS', '3xXbfh2Zoxt3EYkNWcudwSiQhazgigDV');

// Función para conectar a la base de datos
function getConnection() {
    try {
        $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}
?>