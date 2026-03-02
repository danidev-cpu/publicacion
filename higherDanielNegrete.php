<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Higher</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>

<body>
    <h1>Higher</h1>
    <nav>
        <ul>
            <li><a href="index.php">Index.php</a></li>
            <li><a href="higherDanielNegrete.php">Higher.php</a></li>
            <li><a href="blackJackDaniel.php">BlackJack </a></li>

        </ul>
    </nav>



    <?php
//Enunciado del ejercicio Se obtendrá el array de cartas usando la función del script getdeck.
include 'getDeck.php';

// Enunciado del ejercicio Se ordenará aleatoriamente el array cartas (función shuffle).
$baraja = crearBarajaFrancesa();
shuffle($baraja);

//Enunciado del ejercicio Se repartiran 10 cartas para cada jugador 
$jugador1Cartas = [];
$jugador2Cartas = [];

for ($i = 0; $i < 10; $i++) {
    $jugador1Cartas[] = array_shift($baraja); 
    $jugador2Cartas[] = array_shift($baraja); 
}

$nombres = ["Ana", "Luis", "Pedro", "Marta", "Sofía", "Carlos"];


$indice1 = rand(0, count($nombres) - 1);
$nombreJugador1 = $nombres[$indice1];

do {
    $indice2 = rand(0, count($nombres) - 1);
} while ($indice2 === $indice1);

$nombreJugador2 = $nombres[$indice2];


$puntosJugador1 = 0;
$puntosJugador2 = 0;

//Enunciado del ejercicio  Función para convertir valores de cartas a números
function valorCarta($carta){
    if($carta['value'] === 'A') $valor = 14;
    elseif($carta['value'] === 'K') $valor = 13;
    elseif($carta['value'] === 'Q') $valor = 12;
    elseif($carta['value'] === 'J') $valor = 11;
    elseif($carta['value'] === 'JOKER') $valor = -1;
    else $valor = intval($carta['value']);

    return $valor;
}


//Enunciado del ejercicio  Recorremos las cartas
for ($i = 0; $i < count($jugador1Cartas); $i++) {
    $carta1 = $jugador1Cartas[$i];
    $carta2 = $jugador2Cartas[$i];

    $valor1 = valorCarta($carta1);
    $valor2 = valorCarta($carta2);

    $esComodin1 = $carta1['value'] === 'JOKER';
    $esComodin2 = $carta2['value'] === 'JOKER';

    //Enunciado del ejercicio  Definimos un "caso" para el switch
    if ($esComodin1 && $esComodin2) {
        $caso = 'comodin_comodin';
    } elseif ($valor1 === $valor2 && !$esComodin1 && !$esComodin2) {
        $caso = 'igual_valor';
    } elseif ($esComodin1 && !$esComodin2) {
        $caso = 'comodin1';
    } elseif (!$esComodin1 && $esComodin2) {
        $caso = 'comodin2';
    } elseif ($valor1 > $valor2) {
        $caso = 'jugador1_mayor';
    } else {
        $caso = 'jugador2_mayor';
    }

    //Enunciado del ejercicio  Aplicamos puntos según el caso
    switch ($caso) {
        case 'comodin_comodin':
            if ($puntosJugador1 > $puntosJugador2) {
                $puntosJugador1 -= 2;
            } else {
                $puntosJugador2 -= 2;
            }
            break;

        case 'igual_valor':
            $puntosJugador1 += 1;
            $puntosJugador2 += 1;
            break;

        case 'comodin1':
            $puntosJugador1 += 2;
            $puntosJugador2 -= 1;
            break;

        case 'comodin2':
            $puntosJugador2 += 2;
            $puntosJugador1 -= 1;
            break;

        case 'jugador1_mayor':
            $puntosJugador1 += 2;
            break;

        case 'jugador2_mayor':
            $puntosJugador2 += 2;
            break;
    }
}

//Enunciado del ejercicio Mostrar resultados
echo "<h2>Resultados</h2>";
echo "<p>$nombreJugador1: $puntosJugador1 puntos</p>";
echo "<p>$nombreJugador2: $puntosJugador2 puntos</p>";

if ($puntosJugador1 > $puntosJugador2) {
    echo "<p>¡$nombreJugador1 ha ganado!</p>";
} elseif ($puntosJugador2 > $puntosJugador1) {
    echo "<p>¡$nombreJugador2 ha ganado!</p>";
} else {
    echo "<p>Empate</p>";
}






?>



    <h2><?php echo $nombreJugador1; ?></h2>
    <div class="jugador">
        <?php foreach ($jugador1Cartas as $carta): ?>
            <img src="img/<?php echo $carta['image']; ?>"
                alt="<?php echo $carta['value'] . ' de ' . $carta['suit']; ?>">
        <?php endforeach; ?>
    </div>


    <h2><?php echo $nombreJugador2; ?></h2>
    <div class="jugador">
        <?php foreach ($jugador2Cartas as $carta): ?>
            <img src="img/<?php echo $carta['image']; ?>"
                alt="<?php echo $carta['value'] . ' de ' . $carta['suit']; ?>">
        <?php endforeach; ?>
    </div>

</body>

</html>