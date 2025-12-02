<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar Datos Completos</title>
    
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            color: #333;
        }

        h1 {
            color: #0056b3;
            margin-bottom: 30px;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 10px;
        }

        #formulario {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: bold;
            color: #555;
            margin-top: 5px;
        }

        input[type="text"],
        input[type="date"], /* Incluir tipo date */
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            cursor: pointer;
            border: none;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .mensaje-exito, .mensaje-error {
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            font-weight: bold;
        }

        .mensaje-exito {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .mensaje-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

<h1>INSERTAR DATOS COMPLETOS</h1>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formulario">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="apellido">Apellido:</label>
    <input type="text" id="apellido" name="apellido" required>

    <label for="nacimiento">Nacimiento:</label>
    <input type="date" id="nacimiento" name="nacimiento" required>

    <label for="especialidad">Especialidad:</label>
    <input type="text" id="especialidad" name="especialidad" required>

    <input type="submit" value="Guardar Registro">
</form>

<?php
   // Configuración de la conexión a la base de datos
    $servername = "127.0.0.1";
    $username = "root";
    $password = ""; // Verifica si tienes una contraseña para 'root'
    $dbname = "lauraduran"; // Nombre de tu base de datos

    // Crear conexión
    $conn = new mysqli($servername, $username, $password, $dbname, 3307);

    // Verificar la conexión
    if ($conn->connect_error) {
        echo "<div class='mensaje-error'> La conexión a la base de datos falló: " . $conn->connect_error . "</div>";
    } else {
        
        // 1. Obtener y sanear los datos del formulario
        $nombre = $conn->real_escape_string($_POST['nombre']);
        $apellido = $conn->real_escape_string($_POST['apellido']);
        $nacimiento = $conn->real_escape_string($_POST['nacimiento']);
        $especialidad = $conn->real_escape_string($_POST['especialidad']);

        // 2. Preparar la consulta SQL con la tabla 'axlrose'
        $sql = "INSERT INTO axlrose (nombre, apellido, nacimiento, especialidad) 
                VALUES ('$nombre', '$apellido', '$nacimiento', '$especialidad')";

        // 3. Ejecutar la consulta
        if ($conn->query($sql) === TRUE) {
            echo "<div class='mensaje-exito'>Registro insertado correctamente en la tabla **axlrose**!</div>";
        } else {
            echo "<div class='mensaje-error'>Error al insertar el registro: " . $conn->error . "</div>";
        }
    }
?>

</body>
</html>