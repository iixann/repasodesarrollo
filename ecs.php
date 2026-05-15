<?php

date_default_timezone_set("America/Argentina/Buenos_Aires");

function calcular_precio($precio, $descuento){
    $descuento_real = $precio * ($descuento / 100);
    $precio_final = $precio - $descuento_real;
    return $precio_final;
}

$sin_espacios = trim($_POST['nombre']);
$minusculas= strtolower($sin_espacios);

$calcular_precio = calcular_precio($_POST['precio'], $_POST['descuento']);

$fecha = date("Y-m-d H:i:s");

$mensaje = "[$fecha] - Producto: $minusculas - Total: $calcular_precio \n";


$archivo = fopen("descuentos.txt", "a");
if ($archivo){
    fwrite($archivo, $mensaje);
    fclose($archivo);
    echo "Se guardo correctamente";
    echo '<a href="ecs.html">Volver al formulario</a>';
}