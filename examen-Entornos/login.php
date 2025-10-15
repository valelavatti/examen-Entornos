<?php
session_start();

$mysqli = new mysqli("localhost", "usuario_db", "contraseña_db", "nombre_db");

$error = "";
$usuario = "";

if (isset($_COOKIE['last_usuario'])) {
    $usuario = $_COOKIE['last_usuario'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';

    $stmt = $mysqli->prepare("SELECT id, contraseña FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($user_id, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $user_id;
            setcookie('last_username', $username, time() + (7 * 24 * 60 * 60), "/");
            header("Location: productos.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Iniciar sesión</h1>
    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label>Usuario:</label>
        <input type="text" name="usuario" value="<?php echo htmlspecialchars($username); ?>" required><br>
        <label>Contraseña:</label>
        <input type="contraseña" name="contraseña" required><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>