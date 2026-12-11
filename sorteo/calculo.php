<?php
//En estas primeras líneas estamos asignando variables y guardando sus respectivos valores.
$num_jugado = "00091";
$precio_decimo = 20;
$dias_jugados = 0;
$gasto = 0;
$sorteo = "";

//Mientras el número que salga en el sorteo sea diferente al número elegido, seguiremos realizando sorteos.
while ($sorteo != $num_jugado) {
    //Generamos un numero aleatorio entre 0 y 99999
    //str_pad añade ceros a la izquierda hasta completar las 5 cifras.
    $sorteo = str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);

    //Sumamos un dia al contador por cada sorteo realizado.
    $dias_jugados++;

    //Sumamos 20 euros al gasto por cada décimo comprado.
    $gasto += $precio_decimo;
}

//Mostramos distintos mensajes en este caso indicando que ha salido el Gordo.
print "<h1>¡Ha salido el Gordo!</h1>";
//En estos el punto (.) concatena o une el texto de la primera parte con el contenido de la variable $sorteo.
print "<p>Número ganador: " . $sorteo . "</p>";
print "<p>Has gastado: " . $gasto . " €</p>";
print "<p>Has jugado: " . $dias_jugados . " días</p>";
//La función round() redondea el resultado a dos decimales.
print "<p>Has tardado: " . round($dias_jugados / 365, 2) . " años</p>";
?>