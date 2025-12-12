<?php
session_start();

require_once __DIR__ . '/../Servicios/AutentificacionServicio.php';

$auth = new AutentificacionServicio();
$error = '';

if ($auth->usuarioActual()) {
    header("Location: productos.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($auth->login($email, $password, true)) {
        header("Location: productos.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}

$email_cookie = $auth->getEmailCookie();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>Iniciar sesión</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email (Gmail):</label><br>
    <input type="email" name="email" required value="<?php echo htmlspecialchars($email_cookie); ?>">
    <br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Entrar</button>
</form>

</body>
</html>
