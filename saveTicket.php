<?php
    require_once("./_db.php");
    $status= strtoupper( string: $_POST['Status']);
    $solution= strtoupper( string: $_POST['Solution']);
    $inventory= strtoupper( string: $_POST['Inventory']);

    $query="update tickets set status=?, inventory=?, solution=? where id=?";
    $stmt = $conexion->prepare(query: $query);
    $stmt->bind_param(types: "sssi", var: &$status, vars: &$inventory, $solution, $ticketid);
    if($stmt->execute()){
        echo "Success"
    }
    else{
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    
?>