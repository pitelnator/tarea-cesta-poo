<?php
session_start();

require_once __DIR__ . '/../Servicios/AutentificacionServicio.php';
require_once __DIR__ . '/../Servicios/CestaServicio.php';
require_once __DIR__ . '/../Servicios/ProductoServicio.php';

$auth = new AutentificacionServicio();
if (!$auth->usuarioActual()) {
    header("Location: Login.php");
    exit;
}

$pdo = \DB::getConnection();
$productoService = new ProductoServicio($pdo);
$cestaService = new CestaServicio();
$cesta = $cestaService->getCesta();

// Añadir producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add']) && isset($_POST['cod'])) {
    $cod = trim($_POST['cod']);
    if ($cod !== '') {
        $cesta->add($cod);
        $cestaService->guardar($cesta);
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Vaciar cesta desde este formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vaciar'])) {
    $cesta->empty();
    $cestaService->guardar($cesta);
    // Recargamos la páginna
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$productos = $productoService->getAll();
$cesta_detalles = $cesta->getDetalles($productoService);
$total = $cesta->getTotal($productoService);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
</head>
<body>

<header>
    <div>
        <strong>Usuario:</strong> <?php echo htmlspecialchars($auth->usuarioActual()->getEmail()); ?>
    </div>
    <div>
        <form action="logout.php" method="post" style="display:inline;">
            <button type="submit">Cerrar sesión</button>
        </form>
    </div>
</header>

<div class="contenedor">
    <!-- LISTADO DE PRODUCTOS -->
    <div class="productos">
        <h2>Productos</h2>

        <?php if (empty($productos)): ?>
            <p>No hay productos disponibles.</p>
        <?php else: ?>
            <?php foreach ($productos as $p): ?>
                <div class="producto-line">
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="cod" value="<?php echo htmlspecialchars($p->getCod()); ?>">
                        <button type="submit" name="add">Añadir</button>
                    </form>

                    <div class="producto-nombre"><?php echo htmlspecialchars($p->getNombreCorto()); ?></div>
                    <div class="producto-precio"><strong><?php echo number_format($p->getPvp(), 2); ?> €</strong></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- CESTA -->
    <aside class="cesta">
        <h3>Cesta</h3>

        <?php if (empty($cesta_detalles)): ?>
            <p>La cesta está vacía</p>
        <?php else: ?>
            <ul style="padding-left:16px;">
                <?php foreach ($cesta_detalles as $item): ?>
                    <li>
                        <strong><?php echo htmlspecialchars($item['nombre_corto']); ?></strong>
                        <div class="small">Cod: <?php echo htmlspecialchars($item['cod']); ?> — 
                            <?php echo number_format($item['pvp'],2); ?> € × <?php echo (int)$item['cantidad']; ?> =
                            <?php echo number_format($item['subtotal'],2); ?> €
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <p><strong>Total: <?php echo number_format($total,2); ?> €</strong></p>

            <form method="POST" style="display:inline;">
                <button type="submit" name="vaciar">Vaciar cesta</button>
            </form>

            <form action="cesta.php" method="POST" style="display:inline; margin-left:8px;">
                <button type="submit">Comprar</button>
            </form>
        <?php endif; ?>
    </aside>
</div>

</body>
</html>
