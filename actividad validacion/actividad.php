<?php
$nombre_usuario = "Sup";
$max_longitud = 20;
$i = 0;
$nombre_valido = false; 


while ($i < 1) { 
    if (strlen($nombre_usuario) > $max_longitud) {
        $nombre_usuario = substr($nombre_usuario, 0, $max_longitud);
        echo "El nombre de usuario mo es valido: $nombre_usuario\n";
    } else {
        $nombre_valido = true;
    }
    $i++;
}

if ($nombre_valido) {
    echo "El nombre es valido";
} else {
    echo "El nombre es invalido";
}