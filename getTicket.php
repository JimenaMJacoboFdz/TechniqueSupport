<?php
    require_once("./_db.php");
    session_start();

    $query = "SELECT *, 
                DATE_FORMAT(startDate, '%D/%m/%y %h:%i %p') AS formatDate
                FROM tickets 
                WHERE statusTicket='pending' 
                ORDER BY startDate DESC";

    $result = mysqli_query($conexion, $query);

    while ($row = mysqli_fetch_assoc($result)) {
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
        echo "<td><button class='btn btn-primary' onclick='openEditModal(" . $row['id'] . ")'>Edit</button></td>";
        echo "</tr>";
    }
    mysqli_free_result($result);
    mysqli_close($conexion);
?>
