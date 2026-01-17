<?php
// views/eventos/eliminar.php - Eliminar evento definitivamente
require_once '../../config/database.php';

// Verificar que se recibió un ID
if (!isset($_GET['id'])) {
    header('Location: listar.php');
    exit;
}

$id = intval($_GET['id']);

try {
    // Obtener conexión
    $pdo = getConnection();
    
    // Verificar que el evento existe
    $sql_check = "SELECT * FROM eventos WHERE id = :id";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([':id' => $id]);
    $evento = $stmt_check->fetch();
    
    if (!$evento) {
        header('Location: listar.php?mensaje=no_encontrado');
        exit;
    }
    
    // ELIMINAR DEFINITIVAMENTE el registro
    $sql = "DELETE FROM eventos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    
    // Redirigir con mensaje de éxito
    header('Location: listar.php?mensaje=eliminado');
    exit;
    
} catch (PDOException $e) {
    // Si hay error, redirigir con mensaje de error
    header('Location: listar.php?mensaje=error_eliminar');
    exit;
}
?>