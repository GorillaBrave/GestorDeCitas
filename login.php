<?php
session_start();
// Cambia esto por los datos de tu base de datos
$host = 'localhost';
$db   = 'easy_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $password_ingresada = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, nombre FROM alumnos_login WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hash, $nombre);
        $stmt->fetch();
        
        if (password_verify($password_ingresada, $hash)) {
            $_SESSION['alumno_id'] = $id;
            $_SESSION['alumno_logeado'] = true;
            $_SESSION['alumno_nombre'] = $nombre;
            $_SESSION['alumno_usuario'] = $usuario;
            header("Location: index.php"); // Redirige a las reservas si el login es exitoso
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Usuario no encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso al Gimnasio</title>
    <style>
        body { font-family: Arial, sans-serif; background: #ffffffff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); width: 100%; max-width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold;}
        button:hover { background: #c0392b; }
        .error { color: #e74c3c; margin-bottom: 10px; font-weight: bold;}
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Ingresa a tus Clases</h2>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Nombre de usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
