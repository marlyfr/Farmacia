<?php include '../../conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Farmacia</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <h1>Sistema de Gestión de Farmacia</h1>
    </header>
    
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="clientes/listar.php">Clientes</a></li>
            <li><a href="medicamentos/listar.php">Medicamentos</a></li>
            <li><a href="ventas/listar.php">Ventas</a></li>
        </ul>
    </nav>
    
    <main>
        <section class="dashboard">
            <div class="card">
                <h2>Clientes</h2>
                <p>Gestión de clientes registrados</p>
                <a href="clientes/listar.php" class="btn">Ver clientes</a>
            </div>
            
            <div class="card">
                <h2>Medicamentos</h2>
                <p>Inventario de medicamentos</p>
                <a href="medicamentos/listar.php" class="btn">Ver medicamentos</a>
            </div>
            
            <div class="card">
                <h2>Ventas</h2>
                <p>Registro de ventas</p>
                <a href="ventas/listar.php" class="btn">Ver ventas</a>
            </div>
        </section>
    </main>
    
    <footer>
        <p>Sistema de Farmacia &copy; <?php echo date('Y'); ?></p>
    </footer>
</body>
</html>