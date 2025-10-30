<?php
include_once '../db.php';
include_once '../header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

$sql = "SELECT * FROM clientes WHERE id = ?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$cliente = mysqli_fetch_assoc($resultado);

if (!$cliente) {
    echo "<div class='alert alert-danger'>Cliente no encontrado.</div>";
    include_once '../footer.php';
    exit;
}

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);

    if ($nombre && $telefono && $correo) {
        $sql = "UPDATE clientes SET nombre=?, telefono=?, correo=? WHERE id=?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $nombre, $telefono, $correo, $id);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: listar.php?msg=Cliente actualizado correctamente");
            exit;
        } else {
            $mensaje = "Error al actualizar.";
        }
    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
?>

<h2>Editar Cliente</h2>

<?php if ($mensaje): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($cliente['telefono']) ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($cliente['correo']) ?>" required>
    </div>
    <div class="col-12">
        <button class="btn btn-primary" type="submit">Guardar Cambios</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php include_once '../footer.php'; ?>