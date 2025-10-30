<?php
include_once '../db.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $sql = "DELETE FROM clientes WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: listar.php?msg=Cliente eliminado exitosamente");
exit;