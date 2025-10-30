<?php
include_once '../db.php';
include_once '../header.php';

$sql = "SELECT * FROM clientes";
$resultado = mysqli_query($conexion, $sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Clientes</h2>
    <a href="crear.php" class="btn btn-success">Agregar Cliente</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= htmlspecialchars($fila['nombre']) ?></td>
            <td><?= htmlspecialchars($fila['telefono']) ?></td>
            <td><?= htmlspecialchars($fila['correo']) ?></td>
            <td>
                <a href="editar.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                <a href="eliminar.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-danger btn-delete">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include_once '../footer.php'; ?>