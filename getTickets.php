<?php
    // Import connection of the db
    require_once("./_db.php");
    session_start();

    // Get user name
    $userName = $_SESSION['user']['name'] ?? '';

    //Get pending Tickets
    $consult="SELECT *, 
                DATE_FORMAT(startDate, '%D/%m/%y %h:%i %p') AS formatDate
                FROM tickets 
                WHERE statusTicket='pending' 
                ORDER BY startDate DESC";
    
    $result=mysqli_query(mysql:$conexion, query:$consult);
    
    while($row=mysqli_fetch_assoc(result: $result)){
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['error'] . "</td>";
        echo "<td>" . $row['description'] . "</td>";
        echo "<td>" . $row['department'] . "</td>";
        echo "<td>" . $row['phone'] . "</td>";
        echo "<td>" . $row['ext'] . "</td>";
        echo "<td>" . $row['user'] . "</td>";
        echo "<td>" . $row['technician'] . "</td>";
        echo "<td>" . $row['formatDate'] . "</td>";
        echo "<td>" . $row['statusTicket'] . "</td>";
        echo "<td>" . $row['solution'] . "</td>";
        echo "<td> <button class='btn btn-primary edit-btn'
                data-id='" . $row['id'] . "'
                data-bs-toggle='modal'
                data-bs-target='openEditModal(" . $row['id'] . ")'>
                edit
                </button>
                </td>";
        echo "</tr>";
    }

    //mysqli_fetch_result(result: $result);
    mysqli_close(mysql: $conexion);
    
?>