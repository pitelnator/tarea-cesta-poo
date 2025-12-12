<?php
session_start();
require_once __DIR__ . '/../Servicios/AutentificacionServicio.php';

$auth = new AutentificacionServicio();
$auth->logout();

// opcional: destruir sesión completa
session_unset();
session_destroy();

header("Location: Login.php");
exit;
