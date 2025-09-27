<?php
    // checkout if the session is active
    session_start();
    if(!isset($_SESSION['user'])){  
        header(header: "Location: index.php");
        exit();
    }

    // Get logged typeUser
    $typeUser = $_SESSION['user']['type'];  

    $currentPage= basename(path: $_SERVER['PHP_SELF']);

    //Check and redirect depending on the typeUser logged, avoiding the same page
    if($typeUser==="soporte" && $currentPage !== 'pendingTickets.php'){
        header(header: "Location: pendingTickets.php");
    }
    elseif($typeUser==="user" && $currentPage !== 'newTickets.php'){
        header(header: "Location: newTickets.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Pending Tickets</title>
    <style>
            body{
                padding-top: 70px;
            }
            .container.form-register{
                max-width: 400px;
                matgin: 0 auto;
            }
            .navbar-nav .nav-link {
                color: black;
                opacity: 1;
                position: relative;
                transition: opacity 0.2s ease;
                text-decoration: none;
            }
            .navbar-nav .nav-link:before {
                content: "";
                position: absolute;
                width: 100%;
                height: 2px;
                bottom: -2px;
                left: 0;
                background-color: black;
                visibility: hidden;
                transform: scaleX(0);
                transition: visibility 0s linear 0.2s ease;
            }
            .navbar-nav .nav-link:hover:before{
                visibility: visible;
                transform: scaleX(1);
                transition-delay: 0s;
            }
    </style>
</head>
<body>
    <?php
    include('./menu.html');
    ?>
    <div class="container-flui">
        <div class="card p-4">
            <h1 class="text-center mb-4" style="padding: 10px;">
                Pending Tickets
            </h1>
            <table id="tickets" class="table table-striped">
                <thead>
                    <tr>
                        <th>
                            Id
                        </th>
                        <th>
                            Error
                        </th>
                        <th>
                            Description
                        </th>
                        <th>
                            Department
                        </th>
                        <th>
                            Phone
                        </th>
                        <th>
                            Ext
                        </th>
                        <th>
                            User
                        </th>
                        <th>
                            Assigned Technician
                        </th>
                        <th>
                            Date
                        </th>
                        <th>
                            Status
                        </th>
                        <th>
                            Solution
                        </th>
                        <th>
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

<!-- Modal Editar -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        Edit Ticket
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">
                            Status
                        </label>
                        <select name="status" id="status" class="form-control">
                            <option value="pending">
                                Pending
                            </option>
                            <option value="solved">
                                Solved
                            </option>
                            <option value="down">
                                Down
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inventory">
                            Inventory number
                        </label>
                        <input type="text" class="form-control" id="inventory" name="inventory" value="">
                    </div>
                    <div class="form-group">
                        <label for="solution">
                            Solution
                        </label>
                        <textarea class="form-control" name="solution" id="solution" rows="4"></textarea>
                    </div>
                    <input type="hidden" id="ticketId" name="ticketId" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary" onclick="save()">
                        Save changes
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        function updateTickets() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'getTicket.php', true); // 👈 Send ID here

            xhr.onload = function () {
                if (xhr.status === 200) {
                    var ticketsTable = document.getElementById('tickets');

                    if (ticketsTable) {
                        var tbody = ticketsTable.getElementsByTagName('tbody')[0];
                        if (tbody) {
                            tbody.innerHTML = xhr.responseText;
                        } else {
                            console.error("No <tbody> found inside the table with id='tickets'.");
                        }
                    } else {
                        console.error("No table found with id='tickets'.");
                    }
                } else {
                    console.error('Error fetching ticket data. Status: ' + xhr.status);
                    console.error('Response: ' + xhr.responseText);
                }
            };

            xhr.onerror = function () {
                console.error('Network error while trying to fetch data.');
            };

            xhr.send();
        }

        updateTickets();

        function openEditModal(id) {
            const ticketIdInput = document.getElementById('ticketId');
            ticketIdInput.value = id;
 
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'getTickets.php?id=' + id, true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    const ticket = JSON.parse(xhr.responseText);
                    document.getElementById('status').value = ticket.status;
                    document.getElementById('inventory').value = ticket.inventory;
                    document.getElementById('solution').value = ticket.solution;
 
                    const modal = new bootstrap.Modal(document.getElementById('editModal'));
                    modal.show();
                } else {
                    console.error('Error al obtener el ticket');
                }
            };
            xhr.onerror = function () {
                console.error('Error en la solicitud AJAX');
            };
            xhr.send();
        }

        function save(){
            var ticketIdInput= document.getElementById('ticketId');
            var id= ticketIdInput.value;
            var status= document.getElementById('status');
            var solution= document.getElementById('solution');
            var inventory= document.getElementById('inventory');
            var xhr=new XMLHttpRequest();
            xhr.open('POST', 'saveTicket.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload=function(){
                if(xhr.status===200){
                    alert('Successfull update')
                }
            };
            xhr.onerror=function(){
                alert('Error in AJAX request to get the ticket.')
            };
            xhr.send('ticketId' + id + '&status' + status + '&solution' + solution + '&inventory' + inventory);
        };
        
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>