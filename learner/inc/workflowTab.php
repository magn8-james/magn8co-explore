<div class="row">
    <div class="col-9 cardList mt-3">
        <div class="row" style="width: 100%;">
            <div class="col-5">
                <a href="hub.php?tab=workflowTab&view=all&complete=<?php echo isset($_GET['complete']) ? $_GET['complete'] : "hide"; ?>"><button type="button" class="btn btn-md btn-info btn-hub"><strong>All tickets</strong></button></a>
                <a href="hub.php?tab=workflowTab&view=my&complete=<?php echo isset($_GET['complete']) ? $_GET['complete'] : "hide"; ?>"><button type="button" class="btn btn-md btn-info btn-hub"><strong>My tickets</strong></button></a>
                <?php 
                    if ($_GET['complete'] == "show") 
                    { 
                ?>
                        <a href="hub.php?tab=workflowTab&view=<?php echo isset($_GET['view']) ? $_GET['view'] : "all"; ?>&complete=hide"><button type="button" class="btn btn-md btn-info btn-hub"><strong>Hide Completed</strong></button></a>
                <?php
                    }
                    else
                    { 
                ?>
                        <a href="hub.php?tab=workflowTab&view=<?php echo isset($_GET['view']) ? $_GET['view'] : "all"; ?>&complete=show"><button type="button" class="btn btn-md btn-info btn-hub"><strong>Show Completed</strong></button></a>
                <?php 
                    } 
                ?>
            </div>
            <div class="col-7 ticketTitles">
                <h4 class="ticketTitle mb-0">Status</h4>
                <h4 class="ticketTitle mb-0">Priority</h4>
                <h4 class="ticketTitle mb-0">Agent</h4>
                <h4 class="ticketTitle mb-0">View</h4>
            </div>
        </div>
    </div>
    <div class="col-3 cardList mt-3">
        <div class="row" style="width: 100%;">
            <div class="col-12 ticketTitles">
                <a href="create-ticket.php"><button type="button" class="btn btn-md btn-info btn-hub"><strong>Create Ticket</strong></button></a>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-9 cardList mt-3">
        <script>
            function updateWorkflowTicket (id, column, value) 
            {
                $.ajax(
                {
                    url:"updateWorkflowTicket.php",
                    type:'post',
                    data:{ticketID: id, columnID: column, newValue: value}
                });
            };
        </script>
        <?php  
            if (isset($_GET['complete']) && $_GET['complete'] == "show")
            {
                switch ($_GET['view']) 
                {
                    case 'all':
                        $tickets = $scdb->get_results("SELECT * FROM supportTickets WHERE parentID <= 1 ORDER BY ID DESC;");
                        break;
                    case 'my': 
                        $tickets = $scdb->get_results("SELECT * FROM supportTickets WHERE parentID <= 1 AND handlerID = 1 ORDER BY ID DESC;");
                        break;
                    default:
                        $tickets = $scdb->get_results("SELECT * FROM supportTickets WHERE parentID <= 1 ORDER BY ID DESC;");
                        break;
                };
            }
            else
            {
                switch ($_GET['view']) 
                {
                    case 'all':
                        $tickets = $scdb->get_results("SELECT * FROM supportTickets WHERE parentID <= 1 AND statusID != 6 ORDER BY priorityID ASC;");
                        break;
                    case 'my': 
                        $tickets = $scdb->get_results("SELECT * FROM supportTickets WHERE parentID <= 1 AND handlerID = 1 AND statusID != 6 ORDER BY priorityID ASC;");
                        break;
                    default:
                        $tickets = $scdb->get_results("SELECT * FROM supportTickets WHERE parentID <= 1 AND statusID != 6 ORDER BY priorityID ASC;");
                        break;
                };
            }
            $statuses = $scdb->get_results("SELECT * FROM supportStatuses;");
            $priorities = $scdb->get_results("SELECT * FROM supportPriorities;"); 
            $agents = $scdb->get_results("SELECT * FROM supportAgents;");

            foreach ($tickets as $key => $ticket) 
            {
                $client = $scdb->get_row("SELECT * FROM supportClients WHERE ID = " . $ticket->clientID . ";");
                $category = $scdb->get_row("SELECT name FROM supportCategories WHERE ID = " . $ticket->categoryID . ";")->name;
        ?>
            <div class="row portalCard ticket">
                <div class="col-4">
                    <div class="pcTitle">
                        <span class="hubAbbr"><?php echo $client->abbr; ?></span> <?php echo "#" . $ticket->ID . " - " . $category; ?>
                    </div>
                </div>
                <div class="col-8 ticketDropdowns">
                    <select id="status_<?php echo $key; ?>" class="form-control ticketDrop2">
                        <?php  
                            foreach ($statuses as $status) 
                            {
                        ?>
                            <option value="<?php echo $status->ID; ?>" <?php echo $ticket->statusID == $status->ID ? 'selected' : null; ?>><?php echo $status->name ?></option>
                        <?php
                            }
                        ?>
                    </select>
                    <select id="priority_<?php echo $key; ?>" class="form-control ticketDrop2">
                        <?php  
                            foreach ($priorities as $priority) 
                            {
                        ?>
                            <option value="<?php echo $priority->ID; ?>" <?php echo $ticket->priorityID == $priority->ID ? 'selected' : null; ?>><?php echo $priority->name ?></option>
                        <?php
                            }
                        ?>
                    </select>
                    <select id="handler_<?php echo $key; ?>" class="form-control ticketDrop2">
                        <option value="0" <?php echo $ticket->handlerID == 0 ? 'selected' : null; ?>>Unassigned</option>
                        <?php  
                            foreach ($agents as $agent) 
                            {
                        ?>
                            <option value="<?php echo $agent->ID; ?>" <?php echo $ticket->handlerID == $agent->ID ? 'selected' : null; ?>><?php echo $agent->name ?></option>
                        <?php
                            }
                        ?>
                    </select>
                    <a href="view-ticket.php?id=<?php echo $ticket->ID; ?>" class="pcButton ticketBtn"><i class="fas fa-lg fa-clipboard-list"></i> &nbsp; <strong>View Ticket</strong></a>
                </div>
            </div>
            <script>
                $("#status_<?php echo $key; ?>").change(function ()
                {
                    var value = document.getElementById("status_<?php echo $key; ?>").value;
                    updateWorkflowTicket(<?php echo $ticket->ID; ?>, "statusID", value);
                });
                $("#priority_<?php echo $key; ?>").change(function ()
                {
                    var value = document.getElementById("priority_<?php echo $key; ?>").value;
                    updateWorkflowTicket(<?php echo $ticket->ID; ?>, "priorityID", value);
                });
                $("#handler_<?php echo $key; ?>").change(function ()
                {
                    var value = document.getElementById("handler_<?php echo $key; ?>").value;
                    updateWorkflowTicket(<?php echo $ticket->ID; ?>, "handlerID", value);
                });
            </script>
        <?php      
            }
        ?>
    </div>
    <div class="col-3 mt-3">
        <div class="card ticketDetails mr-2">
            <div class="card-body">
                <div class="row ticketDetailsTitle ml-0 mr-0">
                    <h3>Ticket Monitoring:</h3>
                </div>
                <?php
                    $outstanding = $scdb->get_var("SELECT COUNT(*) FROM supportTickets WHERE statusID < 6;");
                    $unassigned = $scdb->get_var("SELECT COUNT(*) FROM supportTickets WHERE handlerID = 0;");
                ?>
                <div class="form-group row mb-0 mt-2">
                    <div class="col-6">
                        <label class="ticketSelect">Outstanding Tickets:</label>
                        <div class="input-group">
                            <input type="text" class="form-control ticketInput" value="<?php echo $outstanding; ?>" disabled>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0 mt-2">
                    <div class="col-6">
                        <label class="ticketSelect">Unassigned Tickets:</label>
                        <div class="input-group">
                            <input type="text" class="form-control ticketInput" value="<?php echo $unassigned; ?>" disabled>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0 mt-2">
                    <div class="col-6">
                        <label class="ticketSelect">Overdue Tickets:</label>
                        <div class="input-group">
                            <input type="text" class="form-control ticketInput" value="0" disabled>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0 mt-2">
                    <div class="col-6">
                        <label class="ticketSelect">Average Ticket Lifespan:</label>
                        <div class="input-group">
                            <input type="text" class="form-control ticketInput" value="04:35" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>