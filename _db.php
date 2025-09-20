<?php
    $host="localhost";
    $user="root";
    $password="root";
    $database="support";

    $conexion=mysqli_Connect(hostname:$host, username:$user, password:$password, database:$database);
    if (!$conexion){
        echo "No se realizó la conección a la base de datos,  el error fue: " . mysqli_connect_error();
    }