<?php

// Declaramos una función que recibe el número introducido por el usuario.
function comprobarsorteo($entrada) {

    // Generamos un número aleatorio entre 0 y 99999 y lo convertimos en una cadena de 5 cifras, añadiendo ceros a la izquierda si es necesario.
    $numero_ganador = sprintf("%05d", random_int(0, 99999));

    // Comprobamos si el número introducido coincide con el número ganador.
    if ($entrada == $numero_ganador) {
        return true; // Devolvemos true si los números coinciden.
    }
    else {
        return false; // Devolvemos false si los números son diferentes.
    }
}

// Inicializamos una variable vacía donde guardaremos el mensaje que mostraremos al usuario.
$mensaje = "";

/*La funcion isset() comprueba si una variable esta definida.En este caso, comprobamos que se haya recibido el parámetro "num" mediante GET.*/

// Comprobamos que exista el parámetro "num" y que no esté vacío.
if (isset($_GET["num"]) && $_GET["num"] !== "")
{
    // Recogemos el número enviado mediante GET y eliminamos los espacios del principio y del final.
    $numero = trim($_GET["num"]);

    // Convertimos los caracteres especiales para evitar que se interpreten como código HTML.
    $numero = htmlspecialchars($numero);

    // Llamamos a la función comprobarsorteo() pasando el número introducido.
    if (comprobarsorteo($numero)) {
        $mensaje = "Tu numero " . $numero . " ha sido premiado"; // Concatenamos el texto con el número introducido para indicar que ha ganado.
    }
    else {
        $mensaje = "Tu numero " . $numero . " no ha sido premiado."; // Concatenamos el texto con el número introducido para indicar que no ha ganado.
    }
}
else
{
    $mensaje = "No ha introducido ningun número"; // Guardamos un mensaje indicando que el usuario no ha introducido ningún número.
}

// Mostramos el mensaje dentro de un párrafo HTML. El punto (.) concatena las diferentes cadenas de texto con el contenido de $mensaje.
print("<p>" . $mensaje . "</p>"); 

?>
