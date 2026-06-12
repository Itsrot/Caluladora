<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php
        $numero1 = $_POST["numero1"];
        $numero2 = $_POST["numero2"];
        $resultado_suma = $numero1 + $numero2;
        $resultado_resta = $numero1 - $numero2;
        $resultado_multiplicacion = $numero1 * $numero2;
        $resultado_division = $numero1 / $numero2;

        echo("<p>Resultado de suma:  $resultado_suma </p><br>");
        echo("<p>Resultado de resta: $resultado_resta </p><br>");
        echo("<p>Resultado de multiplicacion: $resultado_multiplicacion </p><br>");
        echo("<p>Resultado de divicion: $resultado_division </p><br>");
    ?>
    <a href="index.html">Regresar</a>
</body>
</html>