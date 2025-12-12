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
$ProductoServicio = new ProductoServicio($pdo);
$cestaService = new CestaServicio();
$cesta = $cestaService->getCesta();

$cesta_detalles = $cesta->getDetalles($ProductoServicio);
$total = $cesta->getTotal($ProductoServicio);
$cesta_vacia = empty($cesta_detalles);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cesta de la compra</title>
</head>
<body>

<h2>Cesta de la compra</h2>

<?php if ($cesta_vacia): ?>
    <p>La cesta está vacía.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Producto</th>
            <th>Precio (€)</th>
            <th>Cantidad</th>
            <th>Subtotal (€)</th>
        </tr>

        <?php foreach ($cesta_detalles as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['nombre_corto']); ?></td>
                <td><?php echo number_format($item['pvp'], 2); ?></td>
                <td><?php echo $item['cantidad']; ?></td>
                <td><?php echo number_format($item['subtotal'], 2); ?></td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <th colspan="3">TOTAL</th>
            <th><?php echo number_format($total, 2); ?> €</th>
        </tr>
    </table>

    <div class="botones">
        <form action="pagar.php" method="POST" style="display:inline;">
            <button type="submit">Pagar</button>
        </form>

        <form action="logout.php" method="POST" style="display:inline; margin-left:10px;">
            <button type="submit">Desconectar usuario gestor</button>
        </form>
    </div>
<?php endif; ?>

</body>
</html>
