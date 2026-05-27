<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablero de Ajedrez</title>
</head>

<body>
    <?php
    // tablero de ajedrez, 8x8 casillas de 30x30px en el centro de la página.
    echo "<table border='1' align='center'>";
    // creamos 8 filas y 8 columnas usando un bucle for anidado.
    for ($i = 0; $i < 8; $i++) {
        // echo imprime una fila de la tabla en cada iteración del bucle exterior.
        echo "<tr>";
        // En cada fila, se imprimen 8 celdas alternando los colores
        for ($j = 0; $j < 8; $j++) {
            // condicional si la suma de $i y $j es par, la celda es negra, de lo contrario sera blanca. 
            if (($i + $j) % 2 == 0) {
                // echo imprime una celda en cada iteración del bucle interior de color negra.
                echo "<td width='50' height='50' bgcolor='black'></td>";
                // si la suma de $i y $j es impar, la celda es blanca.
            } else {
                // echo imprime una celda en cada iteración de color blanco.
                echo "<td width='50' height='50' bgcolor='white'></td>";
            }
        }
        // echo para imprimir el cierre de la fila de la tabla en cada iteración del bucle exterior.
        echo "</tr>";
    }
    // imprimimos el cierre de la tabla.
    echo "</table>";
    ?>
</body>

</html>