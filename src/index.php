<?php
$conexion = new mysqli("mysql", "usuario", "password", "practica7");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 7</title>
</head>
<body>
    <h1>Hola Mundo</h1>
    <h2>Práctica 7 - Web App con Docker Compose</h2>

    <?php
    if ($conexion->connect_error) {
        echo "<p>Error al conectar con MySQL.</p>";
    } else {
        echo "<p>Conexión a MySQL exitosa.</p>";
    }
    ?>
</body>
</html>