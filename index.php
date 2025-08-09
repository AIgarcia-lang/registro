<?php
session_start();

function mostrarNav() {
    if (!isset($_SESSION['tipo_usuario'])) {
        echo '
        <nav>
            <a href="index.php">Inicio</a> |
            <a href="registro.php">Registrarse</a> |
            <a href="login.php">Iniciar sesión</a>
        </nav>
        ';
    } elseif ($_SESSION['tipo_usuario'] === 'CE') {
        echo '
        <nav>
            <a href="index.php">Inicio</a> |
            <a href="#">Consultar</a> |
            <a href="#">Registrar</a> |
            <a href="#">Modificar</a> |
            <a href="#">Eliminar</a> |
            <a href="logout.php">Salir</a>
        </nav>
        ';
    } elseif ($_SESSION['tipo_usuario'] === 'ES') {
        echo '
        <nav>
            <a href="index.php">Inicio</a> |
            <a href="#">Consultar</a> |
            <a href="#">Registrar</a> |
            <a href="logout.php">Salir</a>
        </nav>
        ';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Instituto de Educación Superior Héroes de la Nación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f9f9f9;
        }
        nav a {
            color: #007BFF;
            text-decoration:none;
            margin: 0 10px;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        img {
            max-width: 80%;
            height: auto;
            margin-top: 20px;
        }
        .contenedor {
            margin: 40px auto;
            max-width: 800px;
            padding: 0 20px;
        }
    </style>
</head>
<body>
    <?php mostrarNav(); ?>
    <div class="contenedor">
        <h1>Instituto de Educación Superior Héroes de la Nación</h1>
        <img src="images/instituto_heroe_nacion.jpg" alt="Instituto de Educación Superior Héroes de la Nación" />
        <p>
            El Instituto de Educación Superior Héroes de la Nación es una institución comprometida con formar profesionales excelentes,
            promoviendo los valores y habilidades necesarias para contribuir con el desarrollo de la sociedad.
        </p>
    </div>
</body>
</html>
