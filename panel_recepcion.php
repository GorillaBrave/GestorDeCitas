<?php
session_start();

// --- CONTRASEÑA MAESTRA PARA LA RECEPCIONISTA ---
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
    header("Location: panel_recep_check.php"); // Asegúrate de que apunte al nombre correcto de este archivo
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

// --- CONEXIÓN A LA BASE DE DATOS ---
$host = 'localhost';
$db   = 'easy_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
$mensaje = "";

// Lógica para registrar un nuevo alumno con Vigencia Personalizada
// Lógica para registrar o RENOVAR un alumno
if (isset($_POST['registrar_alumno'])) {
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario']; 
    $password_plana = $_POST['password'];
    $dias_vigencia = (int)$_POST['dias_vigencia']; 
    
    // Calcular la nueva fecha de vencimiento partiendo de HOY
    $fecha_vencimiento = date('Y-m-d', strtotime("+$dias_vigencia days"));

    // Verificar si el usuario ya existe en alumnos_login
    $check_exist = $conn->prepare("SELECT id FROM alumnos_login WHERE usuario = ?");
    $check_exist->bind_param("s", $usuario);
    $check_exist->execute();
    $res_exist = $check_exist->get_result();

    if ($res_exist->num_rows > 0) {
        // --- MODO RENOVAR / ACTUALIZAR ---
        if (!empty($password_plana)) {
            // Si la recepcionista escribió algo en contraseña, se actualiza
            $password_encriptada = password_hash($password_plana, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE alumnos_login SET nombre = ?, password = ?, vencimiento = ? WHERE usuario = ?");
            $stmt->bind_param("ssss", $nombre, $password_encriptada, $fecha_vencimiento, $usuario);
        } else {
            // Si dejó la contraseña en blanco, se conserva la que ya tenía pero se actualizan los días
            $stmt = $conn->prepare("UPDATE alumnos_login SET nombre = ?, vencimiento = ? WHERE usuario = ?");
            $stmt->bind_param("sss", $nombre, $fecha_vencimiento, $usuario);
        }
        
        if ($stmt->execute()) {
            // Sincronizar también con EasyAppointments por si las dudas
            $update_ea = $conn->prepare("UPDATE ea_users SET custom_field_2 = ?, first_name = ? WHERE custom_field_1 COLLATE utf8mb4_general_ci = ?");
            $update_ea->bind_param("sss", $fecha_vencimiento, $nombre, $usuario);
            $update_ea->execute();

            $mensaje = "<div class='exito'>¡Membresía de '$nombre' RENOVADA con éxito! Nueva fecha: " . date('d/m/Y', strtotime($fecha_vencimiento)) . "</div>";
        } else {
            $mensaje = "<div class='error'>Error al renovar al alumno.</div>";
        }

    } else {
        // --- MODO NUEVO REGISTRO ---
        if (empty($password_plana)) {
            $mensaje = "<div class='error'>La contraseña es obligatoria para alumnos nuevos.</div>";
        } else {
            $password_encriptada = password_hash($password_plana, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO alumnos_login (usuario, password, nombre, vencimiento) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $usuario, $password_encriptada, $nombre, $fecha_vencimiento);
            
            if ($stmt->execute()) {
                $mensaje = "<div class='exito'>¡Nuevo alumno '$nombre' registrado! Vence el: " . date('d/m/Y', strtotime($fecha_vencimiento)) . "</div>";
            } else {
                $mensaje = "<div class='error'>Error al registrar el usuario.</div>";
            }
        }
    }
}

// Lógica para eliminar alumno 
if (isset($_GET['eliminar'])) {
    $id_eliminar = (int)$_GET['eliminar'];
    
    // Primero obtenemos el nombre de usuario para borrarlo también de EasyAppointments si es necesario
    $get_user = $conn->prepare("SELECT usuario FROM alumnos_login WHERE id = ?");
    $get_user->bind_param("i", $id_eliminar);
    $get_user->execute();
    $res = $get_user->get_result()->fetch_assoc();
    
    if ($res) {
        $usuario_borrar = $res['usuario'];
        // Lo borramos de la tabla local
        $stmt = $conn->prepare("DELETE FROM alumnos_login WHERE id = ?");
        $stmt->bind_param("i", $id_eliminar);
        $stmt->execute();
        
        // Opcional: Quitamos su vigencia de EasyAppointments poniendo la fecha en pasado para bloquearlo
        $bloqueo_ea = $conn->prepare("UPDATE ea_users SET custom_field_2 = '2000-01-01' WHERE custom_field_1 = ?");
        $bloqueo_ea->bind_param("s", $usuario_borrar);
        $bloqueo_ea->execute();
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Obtener la lista de alumnos actuales, trayendo también la fecha de vencimiento desde ea_users
// Obtener la lista de alumnos actuales, forzando la homologación de collations con COLLATE
// Obtener la lista directamente de alumnos_login
$alumnos = $conn->query("SELECT id, usuario, nombre, vencimiento FROM alumnos_login ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Recepción - Registro de Alumnos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #ecf0f1; margin: 0; padding: 20px; }
        .container { max-width: 850px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        h1, h2 { color: #2c3e50; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #2ecc71; }
        .logout { background: #e74c3c; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .exito { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #c3e6cb;}
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #f5c6cb;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; }
        .btn-eliminar { background: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px; }
        .status-badge { padding: 4px 8px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .activo { background: #2ecc71; color: white; }
        .vencido { background: #e74c3c; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Panel de Recepción</h1>
            <a href="?logout=1" class="logout">Cerrar Sesión</a>
        </div>

        <?php echo $mensaje; ?>

        <h2>Registrar / Renovar Alumno</h2>
        <form method="POST">
            <div class="form-group">
                <label>Nombre Completo:</label>
                <input type="text" name="nombre" required placeholder="Ej: Juan Pérez">
            </div>
            <div class="form-group">
                <label>Nombre de Usuario (Login / Identificador):</label>
                <input type="text" name="usuario" required placeholder="Ej: juan123">
            </div>
            <div class="form-group">
                <label>Contraseña (Acceso para el alumno):</label>
                <input type="text" name="password" required placeholder="Ej: crossfit2026">
            </div>
            <div class="form-group">
                <label>Días de Vigencia del Plan:</label>
                <select name="dias_vigencia" required>
                    <option value="30" selected>Mensualidad Estándar (30 días)</option>
                    <option value="15">Medio Mes (15 días)</option>
                    <option value="7">Pase Semanal (7 días)</option>
                    <option value="1">Pase del Día (1 día)</option>
                    <option value="90">Trimestre (90 días)</option>
                    <option value="365">Anualidad (365 días)</option>
                </select>
            </div>
            <button type="submit" name="registrar_alumno">Guardar Alumno y Activar Plan</button>
        </form>

        <h2 style="margin-top: 40px;">Alumnos y Estado de Membresías (<?php echo $alumnos->num_rows; ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $alumnos->fetch_assoc()): 
                    $fecha_venc = $row['vencimiento'];
                    $badge_class = "vencido";
                    $badge_text = "Vencido / Inactivo";
                    
                    if (!empty($fecha_venc)) {
                        if (date('Y-m-d') <= $fecha_venc) {
                            $badge_class = "activo";
                            $badge_text = "Activo";
                        }
                        $print_venc = date('d/m/Y', strtotime($fecha_venc));
                    } else {
                        $print_venc = "Sin asignar";
                    }
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                    <td><?php echo $print_venc; ?></td>
                    <td><span class="status-badge <?php echo $badge_class; ?>"><?php echo $badge_text; ?></span></td>
                    <td>
                        <a href="?eliminar=<?php echo $row['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar o suspender a este alumno?');">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if($alumnos->num_rows == 0): ?>
                <tr><td colspan="5" style="text-align:center;">No hay alumnos registrados aún.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>