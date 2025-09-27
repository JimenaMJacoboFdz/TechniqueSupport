<?php
    require_once('./_db.php');
    $username= strtoupper(string: $_POST['username']);
    $name= strtoupper(string: $_POST['name']);
    $password= $_POSR['password'];
    $type = $_POST['type'];
    $hashedPassword= password_hash(password: $password, algo: PASSWORD_DEFAULT);
    $sql= "insert into users(user, password, name, type) VALUES ('$username', '$hashedPassword', '$name', '$type')";
    if($conexion->query(query: $sql)===true){
        echo"<script>window.location.href= 'register1.php'</script>";
    }
    else{
        echo "<script>alert('Error to register user: " . $conexion->error . "';</script>";
        echo"<script>window.location.href= 'register1.php' ; </script>";
    }
    $conexion->close()
?>
