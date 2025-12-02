<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marvel</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top, #0d0d0d, #1a1a1a, #330000);
            color: #fff;
            text-align: center;
            margin: 0;
            padding: 20px;
        }
        h1 {
            font-family: 'Bangers', cursive;
            color: #ff0000;
            font-size: 3rem;
            text-shadow: 2px 2px 10px #ffcc00;
            margin-bottom: 5px;
            letter-spacing: 2px;
        }
        h2 {
            color: #ffcc00;
            font-weight: normal;
            margin-top: 0;
            font-size: 1.3rem;
        }
        table {
            width: 95%;
            margin: 25px auto;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 25px rgba(255, 0, 0, 0.3);
            backdrop-filter: blur(5px);
        }
        th, td {
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        th {
            background: linear-gradient(90deg, #ff0000, #cc0000);
            color: #fff;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
        }
        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.08);
        }
        tr:nth-child(odd) {
            background: rgba(255, 255, 255, 0.03);
        }
        tr:hover {
            background: linear-gradient(90deg, #ffcc00, #ff9900);
            color: #000;
            transition: 0.3s ease;
        }
        td {
            font-size: 0.95rem;
        }
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Poppins:wght@300;500&display=swap');
    </style>
</head>
<body>
    <h1>Personajes de Marvel</h1>
    <h2>personajes</h2>

    <table>
        <tr>
            <th>Nombre</th>
            <th>Alias</th>
            <th>Fecha de Creación</th>
            <th>Descripción</th>
            <th>Cómics</th>
            <th>Superpoderes</th>
        </tr>

        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "marvel616";
        $port = 3307; 

        $conn = new mysqli($servername, $username, $password, $dbname, $port);

        if ($conn->connect_error) {
            die("<tr><td colspan='6'> Error de conexión: " . $conn->connect_error . "</td></tr>");
        }

        $createTables = "
        CREATE TABLE IF NOT EXISTS Personajes (
            PersonajeID INT AUTO_INCREMENT PRIMARY KEY,
            Nombre VARCHAR(100) NOT NULL,
            Alias VARCHAR(100) NOT NULL,
            FechaDeCreacion DATE,
            Descripcion TEXT
        );

        CREATE TABLE IF NOT EXISTS Comics (
            ComicID INT AUTO_INCREMENT PRIMARY KEY,
            Titulo VARCHAR(100) NOT NULL,
            AnioPublicacion VARCHAR(100) NOT NULL,
            Descripcion TEXT
        );

        CREATE TABLE IF NOT EXISTS Superpoderes (
            SuperpoderID INT AUTO_INCREMENT PRIMARY KEY,
            Nombre VARCHAR(50) NOT NULL,
            Descripcion TEXT
        );

        CREATE TABLE IF NOT EXISTS PersonajeComics (
            PersonajeID INT,
            ComicID INT,
            FOREIGN KEY (PersonajeID) REFERENCES Personajes(PersonajeID),
            FOREIGN KEY (ComicID) REFERENCES Comics(ComicID)
        );

        CREATE TABLE IF NOT EXISTS PersonajeSuperpoder (
            PersonajeID INT,
            SuperpoderID INT,
            FOREIGN KEY (PersonajeID) REFERENCES Personajes(PersonajeID),
            FOREIGN KEY (SuperpoderID) REFERENCES Superpoderes(SuperpoderID)
        );
        ";

        if ($conn->multi_query($createTables)) {
            while ($conn->more_results() && $conn->next_result()) {;}
        }

        $check = $conn->query("SELECT COUNT(*) AS total FROM Personajes");
        $row = $check->fetch_assoc();

        if ($row['total'] == 0) {
            $inserts = "
            INSERT INTO Personajes (Nombre, Alias, FechaDeCreacion, Descripcion) VALUES
            ('Peter Parker', 'Spider-Man', '1962-08-01', 'El superhéroe que teje telarañas.'),
            ('Tony Stark', 'Iron Man', '1963-03-01', 'Genio, multimillonario, playboy y filántropo.'),
            ('Steve Rogers', 'Captain America', '1941-03-01', 'El supersoldado con el escudo indestructible.'),
            ('Natasha Romanoff', 'Black Widow', '1964-04-01', 'Espía y luchadora experta.'),
            ('Bruce Banner', 'Hulk', '1962-05-01', 'Se convierte en un gigante verde cuando se enfurece.');

            INSERT INTO Comics (Titulo, AnioPublicacion, Descripcion) VALUES
            ('The Amazing Spider-Man #1', '1963', 'El debut de Spider-Man.'),
            ('Tales of Suspense #39', '1963', 'El nacimiento de Iron Man.'),
            ('Captain America Comics #1', '1941', 'La primera aparición del Capitán América.'),
            ('Tales of Suspense #52', '1964', 'La presentación de Black Widow.'),
            ('The Incredible Hulk #1', '1962', 'El primer cómic de Hulk.');

            INSERT INTO Superpoderes (Nombre, Descripcion) VALUES
            ('Trepar paredes', 'Spider-Man puede adherirse a superficies verticales y techos.'),
            ('Traje de Iron Man', 'Tony Stark utiliza una armadura con numerosas habilidades.'),
            ('Suero del supersoldado', 'Steve Rogers obtiene fuerza y agilidad sobrehumanas.'),
            ('Espionaje y combate', 'Black Widow es experta en espionaje y combate mano a mano.'),
            ('Transformación', 'Bruce Banner se convierte en Hulk con una gran fuerza.');

            INSERT INTO PersonajeSuperpoder (PersonajeID, SuperpoderID) VALUES
            (1, 1), (2, 2), (3, 3), (4, 4), (5, 5);

            INSERT INTO PersonajeComics (PersonajeID, ComicID) VALUES
            (1, 1), (2, 2), (3, 3), (4, 4), (5, 5);
            ";

            if ($conn->multi_query($inserts)) {
                while ($conn->more_results() && $conn->next_result()) {;}
            }
        }

        $sql = "
        SELECT
            p.PersonajeID,
            p.Nombre,
            p.Alias,
            p.FechaDeCreacion,
            p.Descripcion,
            GROUP_CONCAT(DISTINCT c.Titulo SEPARATOR ', ') AS Comics,
            GROUP_CONCAT(DISTINCT s.Nombre SEPARATOR ', ') AS Superpoderes
        FROM Personajes p
        LEFT JOIN PersonajeComics pc ON p.PersonajeID = pc.PersonajeID
        LEFT JOIN Comics c ON pc.ComicID = c.ComicID
        LEFT JOIN PersonajeSuperpoder ps ON p.PersonajeID = ps.PersonajeID
        LEFT JOIN Superpoderes s ON ps.SuperpoderID = s.SuperpoderID
        GROUP BY p.PersonajeID";

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['Nombre']}</td>
                    <td>{$row['Alias']}</td>
                    <td>{$row['FechaDeCreacion']}</td>
                    <td>{$row['Descripcion']}</td>
                    <td>{$row['Comics']}</td>
                    <td>{$row['Superpoderes']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'> No hay personajes en la base de datos.</td></tr>";
        }

        $conn->close();
        ?>
    </table>
</body>
</html>
