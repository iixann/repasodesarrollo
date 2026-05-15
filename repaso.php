<?php
/*
Manejo de archivos en PHP:

1. fopen(nombre_archivo): Abre un archivo o URL.

 w abre el archivo para escritura. Si el archivo no existe, se crea. Si el archivo ya existe, se borra su contenido.
 a añade el contenido al final del archivo.
 r abre el archivo para lectura.

2. fclose(nombre_archivo): Cierra un archivo abierto.

3. fwrite(nombre_archivo, datos): Escribe datos en un archivo abierto. */


//Ejemplo:

if(isset($_POST["enviar"])){
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    
    $archivo = fopen("archivo.txt", "a");
    if ($archivo){
        $nombre_completo = $nombre . " " . $apellido . "\n";
        fwrite($archivo, $nombre_completo);
        fclose($archivo);
        echo "Se guardo correctamente";
    }
}
    
   
    

