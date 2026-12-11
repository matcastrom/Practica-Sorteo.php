<?php
// print() muestra por pantalla el texto que le indicamos entre paréntesis.
print("Formulario para comprobar numeros");
?>

<!-- Indicamos que el documento utiliza HTML5. -->
<!DOCTYPE html>
<!-- Abrimos el documento HTML e indicamos que el idioma es español. -->
<html lang="es">
<!-- Comienza la cabecera del documento, donde se define información de la página. -->
<head>
    <!-- Establecemos la codificación UTF-8 para mostrar correctamente tildes y caracteres especiales. -->
    <meta charset="UTF-8">
    <!-- Establecemos el título que aparecerá en la pestaña del navegador. -->
    <title>Comprobar número</title>
    <!-- Cerramos la cabecera del documento. -->
</head>
<!-- Comienza el cuerpo de la página, donde se encuentra el contenido visible. -->
<body>
    <!-- Mostramos un encabezado de segundo nivel con el título del formulario. -->
    <h2>Formulario de números</h2>

    <!-- Creamos un formulario que enviará los datos al archivo procesa2.php. -->
    <!-- method="GET" indica que los datos se enviarán mediante la URL. -->
    <!-- id="formulario" identifica este formulario. -->
    <form action="procesa2.php" method="GET" id="formulario">

        <!-- Creamos una etiqueta que indica al usuario que debe introducir un número. -->
        <!-- for="numero" relaciona la etiqueta con el campo que tiene id="numero". -->
        <label for="numero">Introduce un número:</label>

        <!-- Creamos un campo de entrada donde el usuario puede introducir un número. -->
        <!-- type="number" indica que solamente se deben introducir valores numéricos. -->
        <!-- id="numero" identifica el campo dentro del documento HTML. -->
        <!-- name="num" establece el nombre del parámetro que recibirá PHP mediante $_GET["num"]. -->
        <input type="number" id="numero" name="num">

        <!-- Creamos un botón que envía los datos del formulario al archivo indicado en action. -->
        <button type="submit">
            Comprobar número
        </button>

        <!-- Creamos un botón que permite borrar los datos introducidos en el formulario. -->
        <button type="reset">
            Borrar datos
        </button>

    <!-- Cerramos el formulario. -->
    </form>
<!-- Cerramos el cuerpo de la página. -->
</body>
<!-- Cerramos el documento HTML. -->
</html>

