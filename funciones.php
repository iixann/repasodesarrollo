<?php

// Funciones: dividir script en partes mas chicas, reutilizar codigo, organizar mejor el codigo.
// Nombre de la funcion, debe estar relacionado a lo que hace el codigo
// Parametros: Datos externos que se usan dentro.

//Ejemplo:
function saludar($nombre){
    echo "Hola, " . $nombre . "!";
}


//Otro Ejemplo:

function sumar($num1, $num2){
    $resultado = $num1 + $num2;
    return $resultado;
}
 // EN ESTE CASO LLAMAMOS A LA FUNCION Y LE PASAMOS LOS PARAMETROS,
 //  PERO EN ESTE CASO SE DENOMINA ARGUMENTOS.
$suma = sumar(20, 367);
echo "El resultado de la suma es: " . $suma;