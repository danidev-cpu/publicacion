<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlackJack</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>

<body>
    <h1>BlackJack</h1>

    <nav>
        <ul>
            <li><a href="index.php">Index.php</a></li>
            <li><a href="higherDanielNegrete.php">Higher.php</a></li>
            <li><a href="blackJackDaniel.php">BlackJack</a></li>
        </ul>
    </nav>

    <?php

    //Se obtendrá el array de cartas usando la función del script getdeck
    include 'getDeck.php';

  //Se extraerán los comodines (función array_pop).
    $baraja = crearBarajaFrancesa();
    for ($i = 0; $i < 2; $i++) {
        $last = array_pop($baraja);
        if (!$last || ($last['suit'] ?? '') !== 'comodín') {
            $baraja[] = $last;
            break;
        }
    }

    //Se ordenará aleatoriamente el array cartas (función shuffle).
    shuffle($baraja);

    //El juego dispondrá de 5 jugadores y la banca (6 en total).
    $numJugadores = 6;
    $nombres = [];
    for ($i = 1; $i <= 5; $i++) $nombres[] = "Jugador $i";
    $nombres[] = "Banca";

   
    $manos = array_fill(0, $numJugadores, []);

    //Se repartirán 2 cartas a cada jugador (extrayéndolas del array funciones: shift_pop o array_shift) alternativamente (una a cada jugador cada vez)
    for ($ronda = 0; $ronda < 2; $ronda++) {
        for ($p = 0; $p < $numJugadores; $p++) {
            $carta = array_shift($baraja);
            if ($carta === null) break 2;
            $manos[$p][] = $carta;
        }
    }

//Se calculará la puntuación de cada jugador (ver abajo cómo se realiza el cálculo)
    function valorMano(array $mano)
    {
        $total = 0;
        $ases = 0;
        foreach ($mano as $carta) {
            $v = $carta['value'];
            if ($v === 'A') {
                $ases++;
                $total += 1;
            } elseif (in_array($v, ['J', 'Q', 'K'])) {
                $total += 10;
            } else {
                $total += intval($v);
            }
        }

       
        for ($i = 0; $i < $ases; $i++) {
            if ($total + 10 <= 21) $total += 10;
        }

        return $total;
    }

  
    for ($p = 0; $p < $numJugadores; $p++) {
        while (valorMano($manos[$p]) < 14) {
            $carta = array_shift($baraja);
            if ($carta === null) break;
            $manos[$p][] = $carta;
        }
    }

  
    $valores = [];
    for ($p = 0; $p < $numJugadores; $p++) {
        $valores[$p] = valorMano($manos[$p]);
    }

    $valorBanca = $valores[5];
    ?>
    <!--Las cartas se mostrarán como imágenes junto con el nombre del jugador.-->

    <h2>Resultados</h2>
    <div class="game">
        <?php for ($p = 0; $p < $numJugadores; $p++): ?>
            <div class="jugador">
                <h3><?php echo $nombres[$p]; ?></h3>
                <div class="cartas">
                    <?php foreach ($manos[$p] as $carta): ?>
                        <img src="img/<?php echo $carta['image']; ?>"
                            alt="<?php echo $carta['value'] . ' de ' . $carta['suit']; ?>">
                    <?php endforeach; ?>
                </div>
                <p>Puntuación: <strong><?php echo $valores[$p]; ?></strong></p>

                <?php if ($p !== 5): ?>
                    <?php
                    $jugVal = $valores[$p];
                    if ($jugVal > 21) {
                        $resultado = "Se pasó (pierde)";
                    } elseif ($valorBanca > 21 && $jugVal <= 21) {
                        $resultado = "Gana (la banca se pasó)";
                    } elseif ($jugVal > $valorBanca && $jugVal <= 21) {
                        $resultado = "Gana";
                    } elseif ($jugVal < $valorBanca && $valorBanca <= 21) {
                        $resultado = "Pierde";
                    } else {
                        $resultado = "Empate";
                    }
                    ?>
                    <p>Resultado: <?php echo $resultado; ?></p>
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>

    <div class="marca-agua">
        <img src="/img/logoBaraja.png" alt="Marca de Agua">
    </div>

    

</body>
</html>
