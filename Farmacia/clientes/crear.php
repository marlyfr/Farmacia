<?php
include_once '../db.php';
include_once '../header.php';

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);

    if ($nombre && $telefono && $correo) {
        $sql = "INSERT INTO clientes (nombre, telefono, correo) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $nombre, $telefono, $correo);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: listar.php?msg=Cliente agregado exitosamente");
            exit;
        } else {
            $mensaje = "Error al guardar el cliente.";
        }
    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
?>

<h2>Agregar Cliente</h2>

<?php if ($mensaje): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" required>
    </div>
    <div class="col-12">
        <button class="btn btn-primary" type="submit">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php include_once '../footer.php'; ?>