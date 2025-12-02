<?php
// ----------------------------------------------------
// MENSAJE OPCIONAL SI TUS FORMULARIOS REGRESAN RESULTADO
// ----------------------------------------------------
$mensaje = isset($_GET['msg']) ? $_GET['msg'] : "";
$clase_msg = (strpos($mensaje, 'éxito') !== false) ? "success" : "error";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Aplicaciones</title>

    <style>
        body {
            margin: 0;
            display: flex;
            font-family: Arial, sans-serif;
            background: #e9ecf3;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #1e1e2f;
            color: white;
            padding: 20px;
            box-sizing: border-box;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
            margin: 12px 0;
            padding: 12px;
            background: #32324a;
            text-decoration: none;
            color: white;
            border-radius: 6px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #4e4e75;
        }

        hr {
            border: 1px solid #555;
            margin: 20px 0;
        }

        /* ===== CONTENIDO ===== */
        .content {
            flex: 1;
            padding: 35px;
        }

        .content h1 {
            font-size: 30px;
            margin-top: 0;
        }

        .mensaje {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            width: 70%;
        }

        .success { background: #c9f7c1; color: #1e6f2e; }
        .error { background: #ffc6c6; color: #8b0000; }

        /* Tarjeta de bienvenida */
        .home-box {
            background: white;
            padding: 20px;
            width: 70%;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }
    </style>

</head>
<body>

<!-- ================== SIDEBAR ================== -->
<div class="sidebar">
    <h2>Panel de Aplicaciones</h2>

    <a href="index.php">Inicio</a>

    <hr>

    <a href="superheroes/insertar_superheroes_.php">Formulario Superhéroes</a>
    <a href="lauraduran/insertart.php">Formulario LauraDuran</a>

    <hr>

    <a href="marvel/marvel.php">Tabla Marvel</a>
    <a href="pokemon/insertart_pokemones.php">Tabla Pokémon</a>
</div>


<!-- ================== CONTENIDO ================== -->
<div class="content">

    <?php if (!empty($mensaje)) : ?>
        <div class="mensaje <?= $clase_msg ?>">
            <?= $mensaje ?>
        </div>
    <?php endif; ?>

    <!-- Página de inicio -->
    <div class="home-box">
        <h1>Bienvenido al Panel</h1>
        <p>Usa el menú de la izquierda para navegar entre los formularios y tablas disponibles.</p>
        <p>Puedes abrir cualquier módulo: Superhéroes, Marvel, Pokémon o LauraDuran.</p>
    </div>

</div>

</body>
</html>
