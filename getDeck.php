


    <?php
    function crearBarajaFrancesa()
    {
        $palos = ['corazones', 'rombos', 'picas', 'tréboles'];
        $valores = ['A', '2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K'];
        $baraja = [];


        foreach ($palos as $palo) {
            foreach ($valores as $valor) {
                $image = generarNombreImagen($palo, $valor);
                $baraja[] = [
                    'suit' => $palo,
                    'value' => $valor,
                    'image' => $image
                ];
            }
        }


        $baraja[] = ['suit' => 'comodín', 'value' => '0', 'image' => 'jok_1.png'];
        $baraja[] = ['suit' => 'comodín', 'value' => '0', 'image' => 'jok_2.png'];

        return $baraja;
    }


    function generarNombreImagen($palo, $valor)
    {

        $abreviaturas = [
            'corazones' => 'cor',
            'rombos' => 'rom',
            'picas' => 'pic',
            'tréboles' => 'tre'
        ];

        $valorFormateado = strtolower($valor);
        if ($valor === 'A') $valorFormateado = '1';
        if ($valor === 'J') $valorFormateado = 'j';
        if ($valor === 'Q') $valorFormateado = 'q';
        if ($valor === 'K') $valorFormateado = 'k';

        $abreviaturaPalo = $abreviaturas[$palo];

        return "{$abreviaturaPalo}_{$valorFormateado}.png";
    }

    ?>