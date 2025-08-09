<?php
session_start();
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = trim($_POST['id_usuario'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido_paterno = trim($_POST['apellido_paterno'] ?? '');
    $apellido_materno = trim($_POST['apellido_materno'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $tipo_usuario = 'ES'; // Solo estudiantes

    if (empty($id_usuario) || empty($nombre) || empty($apellido_paterno) || empty($apellido_materno) || empty($password) || empty($confirm_password)) {
        $error = 'Por favor, completa todos los campos.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM USUARIOS WHERE id_usuario = :id_usuario');
        $stmt->execute([':id_usuario' => $id_usuario]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'El ID de usuario ya existe. Por favor, elige otro.';
        } else {
            // Validar contraseña con explicación:
            // Min 8 caracteres, al menos una letra, número y un carácter especial # $ - _ & %
            $pattern = '/^(?=.*[A-Za-z])(?=.*\d)(?=.*[#\$\-\_\&\%])[A-Za-z\d#\$\-\_\&\%]{8,}$/';
            if ($password !== $confirm_password) {
                $error = 'La contraseña y su confirmación no coinciden.';
            } elseif (!preg_match($pattern, $password)) {
                $error = 'La contraseña debe tener mínimo 8 caracteres, contener letras, números y al menos un carácter especial (#, $, -, _, &, %).';
            } else {
                $hash_password = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare('INSERT INTO USUARIOS (id_usuario, nombre, apellido_paterno, apellido_materno, password, tipo_usuario) VALUES (:id_usuario, :nombre, :apellido_paterno, :apellido_materno, :password, :tipo_usuario)');
                $insert->execute([
                    ':id_usuario' => $id_usuario,
                    ':nombre' => $nombre,
                    ':apellido_paterno' => $apellido_paterno,
                    ':apellido_materno' => $apellido_materno,
                    ':password' => $hash_password,
                    ':tipo_usuario' => $tipo_usuario
                ]);
                $success = 'Registro exitoso. Ahora puedes iniciar sesión.';
            }
        }
    }
}

function mostrarNav() {
    echo '
    <nav>
        <a href="index.php">Inicio</a> |
        <a href="registro.php">Registrarse</a> |
        <a href="login.php">Iniciar sesión</a>
    </nav>
    ';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Registrarse - Instituto de Educación Superior Héroes de la Nación</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; text-align: center; }
        nav a { color: #007BFF; text-decoration:none; margin: 0 10px; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        form {
            margin: 20px auto; background: white; padding: 20px;
            max-width: 400px; border-radius: 5px; box-shadow: 2px 2px 8px #ccc; text-align: left;
        }
        label { display: block; margin-top: 15px; }
        input[type=text], input[type=password] { width: 100%; height: 30px; font-size: 16px; padding: 5px; margin-top:5px; }
        input[type=submit] {
            margin-top: 20px; width: 100%; background-color: #007BFF;
            color: white; border: none; font-size: 18px; padding: 10px; border-radius: 3px; cursor: pointer;
        }
        .error {color: red; margin: 15px;}
        .success {color: green; margin: 15px;}
    </style>
</head>
<body>
    <?php mostrarNav(); ?>
    <h2>Formulario de Registro (Solo Estudiantes)</h2>
    <?php
    if (!empty($error)) {
        echo '<div class="error">' . htmlspecialchars($error) . '</div>';
    }
    if (!empty($success)) {
        echo '<div class="success">' . htmlspecialchars($success) . '</div>';
    }
    ?>
    <form method="POST" action="registro.php" novalidate>
        <label for="id_usuario">ID Usuario:</label>
        <input type="text" name="id_usuario" id="id_usuario" required value="<?php echo htmlspecialchars($_POST['id_usuario'] ?? '') ?>" />
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? '') ?>" />
        <label for="apellido_paterno">Apellido Paterno:</label>
        <input type="text" name="apellido_paterno" id="apellido_paterno" required value="<?php echo htmlspecialchars($_POST['apellido_paterno'] ?? '') ?>" />
        <label for="apellido_materno">Apellido Materno:</label>
        <input type="text" name="apellido_materno" id="apellido_materno" required value="<?php echo htmlspecialchars($_POST['apellido_materno'] ?? '') ?>" />
        <label for="password">Contraseña:</label>
        <input type="password" name="password" id="password" required />
        <label for="confirm_password">Confirmar Contraseña:</label>
        <input type="password" name="confirm_password" id="confirm_password" required />
        <input type="submit" value="Registrarse" />
    </form>
</body>
</html>
