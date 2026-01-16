<?php
// views/eventos/eliminar.php - Cambiar estado de evento a Cancelado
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
    
    // Cambiar estado a Cancelado (soft delete)
    // No eliminamos el registro, solo cambiamos su estado
    $sql = "UPDATE eventos SET estado = 'Cancelado' WHERE id = :id";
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