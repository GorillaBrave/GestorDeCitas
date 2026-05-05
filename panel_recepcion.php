<?php
session_start();

// --- CONTRASEÑA MAESTRA PARA LA RECEPCIONISTA ---
// Cámbiala por la contraseña que quieras que use la recepcionista
$password_recepcionista = 'admin123';

// Lógica de inicio de sesión de la recepcionista
if (isset($_POST['login_admin'])) {
    if ($_POST['password_admin'] === $password_recepcionista) {
        $_SESSION['admin_logeado'] = true;
    } else {
        $error_admin = "Contraseña incorrecta";
    }
}

// Lógica para cerrar sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: panel_recepcion.php");
    exit;
}

// Si la recepcionista no ha iniciado sesión, mostrar el formulario de acceso
if (!isset($_SESSION['admin_logeado']) || $_SESSION['admin_logeado'] !== true) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Acceso Recepción</title>
        <style>
            body { font-family: Arial; background: #34495e; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .box { background: white; padding: 40px; border-radius: 10px; text-align: center; }
            input { padding: 10px; width: 100%; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
            button { padding: 10px; width: 100%; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; }
        </style>
    </head>
    <body>
        <div class="box">
            <h2>Acceso Recepción</h2>
            <?php if(isset($error_admin)) echo "<p style='color:red;'>$error_admin</p>"; ?>
            <form method="POST">
                <input type="password" name="password_admin" placeholder="Contraseña Maestra" required>
                <button type="submit" name="login_admin">Entrar al Panel</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// --- SI LLEGAMOS AQUÍ, LA RECEPCIONISTA YA INICIÓ SESIÓN ---

// Tomé los datos de tu base de datos directamente de tu login.php
$host = 'localhost';
$db   = 'easy_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

$mensaje = "";

// Lógica para registrar un nuevo alumno
if (isset($_POST['registrar_alumno'])) {
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $password_plana = $_POST['password'];
    
    // Encriptar la contraseña por seguridad (para que no se guarde en texto plano)
    $password_encriptada = password_hash($password_plana, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO alumnos_login (usuario, password, nombre) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $usuario, $password_encriptada, $nombre);
    
    if ($stmt->execute()) {
        $mensaje = "<div class='exito'>¡Alumno '$nombre' registrado correctamente!</div>";
    } else {
        $mensaje = "<div class='error'>Error al registrar: El usuario '$usuario' tal vez ya existe. Intenta con otro.</div>";
    }
}

// Lógica para eliminar alumno 
if (isset($_GET['eliminar'])) {
    $id_eliminar = (int)$_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM alumnos_login WHERE id = ?");
    $stmt->bind_param("i", $id_eliminar);
    $stmt->execute();
    header("Location: panel_recepcion.php");
    exit;
}

// Obtener la lista de alumnos actuales
$alumnos = $conn->query("SELECT id, usuario, nombre FROM alumnos_login ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Recepción - Registro de Alumnos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #ecf0f1; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        h1, h2 { color: #2c3e50; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #2ecc71; }
        .logout { background: #e74c3c; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .exito { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #c3e6cb;}
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #f5c6cb;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; }
        .btn-eliminar { background: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Panel de Recepción</h1>
            <a href="?logout=1" class="logout">Cerrar Sesión</a>
        </div>

        <?php echo $mensaje; ?>

        <h2>Registrar Nuevo Alumno</h2>
        <form method="POST">
            <div class="form-group">
                <label>Nombre Completo:</label>
                <input type="text" name="nombre" required placeholder="Ej: Juan Pérez">
            </div>
            <div class="form-group">
                <label>Nombre de Usuario (Login):</label>
                <input type="text" name="usuario" required placeholder="Ej: juan123">
            </div>
            <div class="form-group">
                <label>Contraseña (El alumno la usará):</label>
                <input type="text" name="password" required placeholder="Ej: crossfit2026">
            </div>
            <button type="submit" name="registrar_alumno">Guardar Alumno</button>
        </form>

        <h2 style="margin-top: 40px;">Alumnos Registrados (<?php echo $alumnos->num_rows; ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $alumnos->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                    <td>
                        <a href="?eliminar=<?php echo $row['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar a este alumno? Ya no podrá reservar.');">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if($alumnos->num_rows == 0): ?>
                <tr><td colspan="3" style="text-align:center;">No hay alumnos registrados aún.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
