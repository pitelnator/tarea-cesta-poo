<?php
session_start();

require_once __DIR__ . '/../Servicios/CestaServicio.php';

$cestaService = new CestaService();
$cesta = $cestaService->getCesta();
$cesta->empty();
$cestaService->guardar($cesta);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pago realizado</title>
</head>
<body>

<h2>Gracias por tu compra</h2>

<p>
    ¿Quiere <a href="productos.php">comenzar de nuevo</a>?
</p>

</body>
</html>
