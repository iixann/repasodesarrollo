<?php

// Variables
// Locales
// Globales

$precio = 1000; 

function mostrar_precio(){
    global $precio; // Para acceder a la variable global dentro de la funcion, se debe usar la palabra clave "global"
    return $precio;
}


//Variables Globales 

//$_POST = TRAE DATOS POR EL METODO POST DESDE EL FORMULARIO
//$_GET = TRAE DATOS POR EL METODO GET POR URL
//$_SESSION = ALMACENA DATOS EN UNA SESION
//$_SERVER = ALMACENA INFORMACION DEL SERVIDOR
//$_COOKIE = ALMACENA DATOS EN COOKIES DE PREFERENCIAS DEL USUARIO
