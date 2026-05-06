<?php
$host = 'localhost';
$db   = 'easy_db'; // Misma que usaste en tu login
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$new_password = password_hash('admin123', PASSWORD_DEFAULT);

// EasyAppointments usa "ea_users" por defecto para sus usuarios internos
$sql = "UPDATE ea_users SET password = ? WHERE id_roles = (SELECT id FROM ea_roles WHERE slug = 'admin' LIMIT 1)";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("s", $new_password);
    if ($stmt->execute()) {
        echo "<div style='font-family: Arial; text-align: center; margin-top: 50px;'>";
        echo "<h1 style='color: #27ae60;'>¡Contraseña Reseteada con Éxito!</h1>";
        echo "<h2>Tu nueva contraseña es: <span style='color: red;'>admin123</span></h2>";
        
        // Obtener el correo (usuario) para recordárselo al cliente
        $res = $conn->query("SELECT email FROM ea_users WHERE id_roles = (SELECT id FROM ea_roles WHERE slug = 'admin' LIMIT 1)");
        if ($row = $res->fetch_assoc()) {
            echo "<h2>Tu usuario (Email) es: <span style='color: blue;'>" . htmlspecialchars($row['email']) . "</span></h2>";
        }
        
        echo "<br><br>";
        echo "<a href='index.php/login' style='padding: 10px 20px; background: #2980b9; color: white; text-decoration: none; border-radius: 5px; font-size: 18px;'>Ir al Login de Administrador</a>";
        echo "<p style='margin-top: 20px; color: gray;'>Por seguridad, borra este archivo (reset_admin.php) de tu carpeta después de usarlo.</p>";
        echo "</div>";
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
} else {
    echo "Error preparando la consulta (¿Tal vez el prefijo de tu tabla no es ea_?): " . $conn->error;
}
?>
