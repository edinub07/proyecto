<?php
$mensaje_resultado = ""; 
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "superheroes"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $conn = new mysqli($servername, $username, $password, $dbname, 3307);

    if ($conn->connect_error) {
      
        $mensaje_resultado = "Error de conexión: " . $conn->connect_error . ". Asegúrate de que MySQL esté iniciado en XAMPP."; 
    } else {
        
        // 2. Recolección de datos
        $nombre = trim($_POST['nombre']);
        $alias = trim($_POST['alias']);
        $fecha_creacion = $_POST['fechadecreacion'];
        $descripcion = trim($_POST['descripcion']);
        

        $comic_id = $_POST['comic_id'];  
        $superpoder_id = $_POST['superpoder_id']; 
        $comic_titulo = trim($_POST['comic_titulo']);
        $superpoder_nombre = trim($_POST['superpoder_nombre']);

        $sql = "INSERT INTO superheroes (
                    nombre, alias, fecha_creacion, descripcion, 
                    comic_id, superpoder_id, comic_titulo, superpoder_nombre
                ) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("ssssiiss", 
                $nombre, $alias, $fecha_creacion, $descripcion, 
                $comic_id, $superpoder_id, $comic_titulo, $superpoder_nombre
            );

            if ($stmt->execute()) {
                $mensaje_resultado = "Nuevo superhéroe y datos relacionados insertados con éxito.";
            } else {
                $mensaje_resultado = "Error al ejecutar la inserción: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensaje_resultado = "Error al preparar la consulta SQL: " . $conn->error;
        }

        $conn->close();
    } 
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primera tabla de la base de datos</title>
    
    <style>

    body { 
        background-image: url('imagen/ironman.jpg');
        background-size: cover; 
        font-family: Arial, sans-serif;
        color: #ffffff; 
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }
    
    form {
        background-color: rgba(0, 0, 0, 0.75); 
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.8); 
        width: 450px; 
    }

    h1 {
        color: #ff5722; 
        text-align: center;
        font-size: 1.5em;
        margin-bottom: 30px;
        font-weight: bold;
    }
    
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #ccc;
        margin-top: 15px;
    }
    
    input[type="text"], 
    input[type="date"], 
    textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #666;
        border-radius: 4px;
        box-sizing: border-box; 
        background-color: #555; 
        color: #fff; 
    }
    
    textarea {
        resize: vertical;
    }

    input[type="submit"] {
        background-color: #00bcd4; 
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.1em;
        font-weight: bold;
        display: block; 
        width: 100%;
        margin-top: 20px;
        transition: background-color 0.3s;
    }
    input[type="submit"]:hover {
        background-color: #00acc1;
    }
    
    .resultado { 
        padding: 15px; 
        margin-bottom: 20px; 
        border-radius: 4px; 
        text-align: center;
        font-weight: bold;
    }
    .success { 
        background-color: #28a745; 
        color: white; 
    }
    .error { 
        background-color: #dc3545; 
        color: white; 
    }
    </style>
</head>
<body>

    <form method="post" action="">
        
        <h1>Primera tabla de la base de datos</h1> 

        <?php
        
        if (!empty($mensaje_resultado)) {
            $clase_css = (strpos($mensaje_resultado, 'éxito') !== false) ? 'success' : 'error';
            echo "<div class='resultado $clase_css'>$mensaje_resultado</div>";
        }
        ?>
        
        <label for="nombre">Nombre del Superheroe:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="alias">Alias del Superheroe:</label>
        <input type="text" id="alias" name="alias" required>

        <label for="fechadecreacion">Fecha de Creacion:</label>
        <input type="date" id="fechadecreacion" name="fechadecreacion" required>

        <label for="descripcion">Descripcion del Superheroe:</label>
        <textarea id="descripcion" name="descripcion" rows="4" required></textarea>

        <label for="comic_titulo">Título del Cómic:</label>
        <input type="text" name="comic_titulo" required>

        <label for="superpoder_nombre">Nombre del Superpoder:</label>
        <input type="text" name="superpoder_nombre" required>
        
        <input type="hidden" name="comic_id" value="1"> 
        <input type="hidden" name="superpoder_id" value="1"> 

        <input type="submit" value="Guardar Datos">
    </form>

</body>
</html>