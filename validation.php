<?php
    session_start();
    require_once('_db.php');
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql="SELECT * FROM user WHERE user='$username'";
    $result= $conexion->query(query: $sql);
    if($result->num_rows >0){
        $row = $result->fetch_assoc();
        $hashedPassword= $row['password'];
    }
    if(password_verify(password:$password, hash:$hashedPassword)){
        $typeUser = $row['type'];
        $userName = $row['username'];
        $_SESSION['user'] = [
            'type' => $typeUser,
            'username' => $userName
        ];

        if($typeUser==="support"){
            header(header: "Location: pendingTicketsSop.php");
        }
        else{
            if($typeUser==="user"){
                header(header: "Location: newTickets.php");
            }
            else{
                if($typeUser==="admin"){
                header(header: "Location: pendingTickets.php");
                }
            }
        }

        exit();
    }
    $conexion->close();
?>