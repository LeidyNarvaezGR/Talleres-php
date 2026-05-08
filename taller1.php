<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
        <?php
        function esPalindromo($texto){
            $texto = strtolower(preg_replace('/[^a-záéíóú]/u','',$texto));
            $invertidor = strrev($texto);
            return $texto === $invertidor;
        }

        $entrada = "La ruta natural";

        if (esPalindromo($entrada)){
            $resultado = "'$entrada'es un palíndromo.";
        }else {
            $resultado = "'$entrada'no es un palíndromo";
        }
        echo $resultado;
        ?>
    </p>


</body>
</html>