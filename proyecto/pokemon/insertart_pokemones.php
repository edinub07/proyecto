<?php
$pokemones = [
    ['id' => 1, 'nombre' => 'Bulbasaur', 'hp' => 45, 'ataque' => 49, 'defensa' => 49, 'ataque_especial' => 65, 'defensa_especial' => 65, 'especial' => 45, 'velocidad' => 45, 'historia' => 'Bulbasaur es un Pokémon de tipo Planta/Veneno. Nace con una semilla en el lomo que crece a medida que evoluciona.', 'creacion' => '2024-01-15', 'foto' => 'bulbasaur.png'],
    
    ['id' => 2, 'nombre' => 'Charmander', 'hp' => 39, 'ataque' => 52, 'defensa' => 43, 'ataque_especial' => 60, 'defensa_especial' => 50, 'especial' => 65, 'velocidad' => 65, 'historia' => 'Charmander es un Pokémon de tipo Fuego. La llama en su cola indica su estado de salud y emociones.', 'creacion' => '2024-01-16', 'foto' => 'charmander.png'],
    
    ['id' => 3, 'nombre' => 'Eevee', 'hp' => 55, 'ataque' => 55, 'defensa' => 50, 'ataque_especial' => 45, 'defensa_especial' => 65, 'especial' => 55, 'velocidad' => 55, 'historia' => 'Eevee es un Pokémon de tipo Normal conocido por su inestabilidad genética. Puede evolucionar en diversas formas.', 'creacion' => '2024-01-17', 'foto' => 'eevee.png'],
    
    ['id' => 4, 'nombre' => 'Jigglypuff', 'hp' => 115, 'ataque' => 45, 'defensa' => 20, 'ataque_especial' => 45, 'defensa_especial' => 25, 'especial' => 20, 'velocidad' => 20, 'historia' => 'Jigglypuff es un Pokémon de tipo Normal/Hada. Canta una canción de cuna que hace dormir a quien la escucha.', 'creacion' => '2024-01-18', 'foto' => 'jigglypuff.png'],
    
    ['id' => 5, 'nombre' => 'Marill', 'hp' => 70, 'ataque' => 20, 'defensa' => 50, 'ataque_especial' => 20, 'defensa_especial' => 50, 'especial' => 40, 'velocidad' => 40, 'historia' => 'Marill es un Pokémon de tipo Agua/Hada. La bola en su cola está llena de aceite que es más ligero que el agua.', 'creacion' => '2024-01-19', 'foto' => 'marill.png'],
    
    ['id' => 6, 'nombre' => 'Misdreavus', 'hp' => 60, 'ataque' => 60, 'defensa' => 60, 'ataque_especial' => 85, 'defensa_especial' => 85, 'especial' => 85, 'velocidad' => 85, 'historia' => 'Misdreavus es un Pokémon de tipo Fantasma. Se alimenta de los gritos de miedo de las personas.', 'creacion' => '2024-01-20', 'foto' => 'misdreavus.png'],
    
    ['id' => 7, 'nombre' => 'Pikachu', 'hp' => 35, 'ataque' => 55, 'defensa' => 40, 'ataque_especial' => 50, 'defensa_especial' => 50, 'especial' => 90, 'velocidad' => 90, 'historia' => 'Pikachu es un Pokémon de tipo Eléctrico. Cuando se enfada, libera instantáneamente la energía almacenada en sus mejillas.', 'creacion' => '2024-01-21', 'foto' => 'pikachu.png'],
    
    ['id' => 8, 'nombre' => 'Psyduck', 'hp' => 50, 'ataque' => 52, 'defensa' => 48, 'ataque_especial' => 65, 'defensa_especial' => 50, 'especial' => 55, 'velocidad' => 55, 'historia' => 'Psyduck es un Pokémon de tipo Agua. Sufre constantemente de dolores de cabeza que liberan poderes psíquicos.', 'creacion' => '2024-01-22', 'foto' => 'psyduck.png'],
    
    ['id' => 9, 'nombre' => 'Squirtle', 'hp' => 44, 'ataque' => 48, 'defensa' => 65, 'ataque_especial' => 50, 'defensa_especial' => 64, 'especial' => 43, 'velocidad' => 43, 'historia' => 'Squirtle es un Pokémon de tipo Agua. Cuando se siente amenazado, retrae sus patas y cabeza dentro de su caparazón.', 'creacion' => '2024-01-23', 'foto' => 'squirtle.png'],
    
    ['id' => 10, 'nombre' => 'Vulprix', 'hp' => 38, 'ataque' => 41, 'defensa' => 40, 'ataque_especial' => 50, 'defensa_especial' => 65, 'especial' => 65, 'velocidad' => 65, 'historia' => 'Vulpix es un Pokémon de tipo Fuego. Al nacer, tiene una cola blanca que se divide en seis colas rojas.', 'creacion' => '2024-01-24', 'foto' => 'vulprix.png']
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pokémones</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #87CEEB 0%, #4682B4 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1300px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        h1 {
            text-align: center;
            color: #2E86AB;
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
        }
        
        th, td {
            border: 1px solid #E0F7FA;
            padding: 12px;
            text-align: center;
        }
        
        th {
            background: #2E86AB;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background: #F8FDFF;
        }
        
        .pokemon-img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 8px;
            border: 2px solid #87CEEB;
            background: #F0F8FF;
        }
        
        .pokemon-name {
            color: #2E86AB;
            font-weight: bold;
        }
        
        .stats {
            font-weight: bold;
            color: #1B5E7A;
        }
        
        .historia {
            max-width: 300px;
            text-align: left;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pokémones</h1>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>HP</th>
                    <th>Ataque</th>
                    <th>Defensa</th>
                    <th>Ataque Esp</th>
                    <th>Defensa Esp</th>
                    <th>Especial</th>
                    <th>Velocidad</th>
                    <th>Historia</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pokemones as $pokemon): ?>
                <tr>
                    <td class="stats"><?php echo $pokemon['id']; ?></td>
                    
                    <td>
                        <img src="pokemones/<?php echo $pokemon['foto']; ?>" 
                             alt="<?php echo $pokemon['nombre']; ?>" 
                             class="pokemon-img"
                             title="<?php echo $pokemon['nombre']; ?>">
                    </td>
                    
                    <td class="pokemon-name"><?php echo $pokemon['nombre']; ?></td>
                    <td class="stats"><?php echo $pokemon['hp']; ?></td>
                    <td class="stats"><?php echo $pokemon['ataque']; ?></td>
                    <td class="stats"><?php echo $pokemon['defensa']; ?></td>
                    <td class="stats"><?php echo $pokemon['ataque_especial']; ?></td>
                    <td class="stats"><?php echo $pokemon['defensa_especial']; ?></td>
                    <td class="stats"><?php echo $pokemon['especial']; ?></td>
                    <td class="stats"><?php echo $pokemon['velocidad']; ?></td>
                    
                    <td class="historia">
                        <?php echo $pokemon['historia']; ?>
                    </td>
                    
                    <td><?php echo $pokemon['creacion']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>