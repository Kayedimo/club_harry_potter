<?php
// views/miembros/eliminar.php - Eliminar miembro definitivamente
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
    
    // Verificar que el miembro existe
    $sql_check = "SELECT * FROM miembros WHERE id = :id";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([':id' => $id]);
    $miembro = $stmt_check->fetch();
    
    if (!$miembro) {
        header('Location: listar.php?mensaje=no_encontrado');
        exit;
    }
    
    // ELIMINAR DEFINITIVAMENTE el registro
    $sql = "DELETE FROM miembros WHERE id = :id";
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