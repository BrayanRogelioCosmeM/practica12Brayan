<!DOCTYPE html>
<html lang="es-mx">
<head>
    <meta charset="UTF-8">
    <title>Práctica 12 - PHP STEM</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/problemas.css">
    <link href="https://fonts.googleapis.com/css?family=Rambla" rel="stylesheet">
</head>
<body>
    <section class="wrapper">
        <header>
            <h1 class="logo"><a href="index.php">PHP STEM</a></h1>
            <nav>
                <ul>
                    <li><a href="index.php" class="current">Inicio</a></li>
                    <li><a href="acercade.php">Acerca de</a></li>
                </ul>
            </nav>
        </header>

        <section id="contenedor">
            <section class="problema">
                <h2>Problema: calcular la densidad de la Tierra</h2>
                <p>
                    El radio de la Tierra es de 6 378 km y su masa aproximada es de
                    5.972 × 10<sup>24</sup> kg.
                </p>
                <p>
                    a) ¿Cuál es la densidad promedio de la Tierra?<br>
                    b) Si el radio de la Tierra se redujera a una tercera parte y su masa no cambiara, ¿cuál sería su densidad?<br>
                    c) Si el radio de la Tierra y su masa se redujeran a una tercera parte, ¿su densidad sería la misma? ¿Por qué?
                </p>
            </section>

            <section class="formulas">
                <h2>Fórmulas utilizadas</h2>
                <p>Densidad = Masa / Volumen</p>
                <p>Volumen de una esfera = (4/3)πr<sup>3</sup></p>
            </section>

            <section class="datos">
                <h2>Datos</h2>
                <p>Masa = 5.972 × 10<sup>24</sup> kg</p>
                <p>Radio = 6 378 km = 6 378 000 m</p>
            </section>

            <section class="calculos">
                <h2>Solución</h2>
                <?php
                    function calcular_densidad($masa, $radio) {
                        $pi = 3.14159265359;
                        $volumen = (4 / 3) * $pi * pow($radio, 3);
                        $densidad = $masa / $volumen;
                        return [$densidad, $volumen];
                    }

                    $masa = 5.972E24;
                    $radio = 6378000;

                    list($densidad, $volumen) = calcular_densidad($masa, $radio);

                    $radio_tercera_parte = $radio / 3;
                    list($densidad_radio_menor, $volumen_radio_menor) = calcular_densidad($masa, $radio_tercera_parte);

                    $masa_tercera_parte = $masa / 3;
                    list($densidad_masa_radio_menor, $volumen_masa_radio_menor) = calcular_densidad($masa_tercera_parte, $radio_tercera_parte);
                ?>

                <p>
                    a) Volumen de la Tierra:
                    <?php echo number_format($volumen, 2); ?> m<sup>3</sup>
                </p>
                <p>
                    Densidad promedio:
                    <?php echo number_format($densidad, 2); ?> kg/m<sup>3</sup>
                </p>

                <p>
                    b) Si el radio se reduce a una tercera parte y la masa no cambia,
                    la densidad aumenta porque el volumen disminuye bastante.
                    Nueva densidad:
                    <?php echo number_format($densidad_radio_menor, 2); ?> kg/m<sup>3</sup>
                </p>

                <p>
                    c) Si la masa y el radio se reducen a una tercera parte, la densidad no queda igual.
                    La masa baja 3 veces, pero el volumen baja 27 veces porque depende de r<sup>3</sup>.
                    Nueva densidad:
                    <?php echo number_format($densidad_masa_radio_menor, 2); ?> kg/m<sup>3</sup>
                </p>
            </section>

            <section class="resultado">
                <h2>Resultado final</h2>
                <div id="resultado">
                    <p><strong>Densidad de la Tierra:</strong> <?php echo number_format($densidad, 2); ?> kg/m<sup>3</sup></p>
                    <p><strong>Con radio reducido a 1/3:</strong> <?php echo number_format($densidad_radio_menor, 2); ?> kg/m<sup>3</sup></p>
                    <p><strong>Con masa y radio reducidos a 1/3:</strong> <?php echo number_format($densidad_masa_radio_menor, 2); ?> kg/m<sup>3</sup></p>
                </div>
            </section>
        </section>

        <footer class="pie">
            <p>Common Core versión 3.0 SciSoft 2025</p>
        </footer>
    </section>
</body>
</html>
