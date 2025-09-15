<?php 
    include 'load-hub.php'; 
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);
    
    $icon_path = 'assets/images/magn8-favicon.png';
    $title = 'Magn8 Hub | powered by magn8';

    $categories = $scdb->get_results("SELECT * FROM supportCategories;");
    $clients = $scdb->get_results("SELECT * FROM supportClients;");
    $statuses = $scdb->get_results("SELECT * FROM supportStatuses;");
    $priorities = $scdb->get_results("SELECT * FROM supportPriorities;");
    $agents = $scdb->get_results("SELECT * FROM supportAgents;");

    if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['createTicket'])
    {
        $inserted = $scdb->insert('supportTickets', [
            'userID' => $_POST['ticketHandler'],
            'clientID' => $_POST['ticketClient'],
            'categoryID' => $_POST['ticketCategory'],
            'priorityID' => $_POST['ticketPriority'],
            'statusID' => $_POST['ticketStatus'],
            'groupID' => 1,
            'handlerID' => $_POST['ticketHandler'],
            'createdAt' => time()
        ]);
        $id = $scdb->getInsert_id();
        $inserted = $scdb->insert('supportMessages', [
            'ticketID' => $id,
            'user' => $_POST['ticketHandler'],
            'content' => $_POST['replyContent'],
            'internal' => 1,
            'timePosted' => time()
        ]);
        header("Location: view-ticket.php?id=" . $id);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $icon_path ?>">
    <title><?php echo $title ?></title>
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="dist/css/style.min.css" rel="stylesheet">
    <link href="dist/css/hub.css" rel="stylesheet">
</head>
<body>
    <div class="hubNav">
        <img src="assets/images/system-logo.jpg" alt="Magn8 Logo">
        <div class="navItems">
            <a href="hub.php?tab=portalTab" class="navItem" id="portalNavItem">Portal</a>
            <a href="hub.php?tab=dashboardTab" class="navItem" id="dashboardNavItem">Dashboard</a>
            <a href="hub.php?tab=workflowTab" class="navItem navCurrent" id="workflowNavItem">Workflow</a>
            <a href="hub.php?tab=libraryTab" class="navItem" id="libraryNavItem">Library</a>
        </div>
    </div>

    <div class="row mt-2 ml-2">
        <div class="col-12">
            <h2><span class="hubAbbr">Create Ticket</h2>
        </div>
    </div>

    <div class="row mt-2 ml-2">
        <form method="post" id="newReply" class="row" style="width: 100%;">
            <div class="col-sm-8">
                <div class="card ticketDetails mr-2">
                    <div class="card-body">
                        <div class="row ticketDetailsTitle mb-2 ml-0 mr-0">
                            <h3>Ticket Description:</h3>
                            <div>
                                <a href="hub.php?tab=workflowTab"><button type="button" class="btn btn-md btn-danger"><strong>Cancel Ticket</strong></button></a>
                                <button type="submit" name="createTicket" value="createTicket" class="btn btn-md btn-success ml-2"><strong>Submit Ticket</strong></button>
                            </div>
                        </div>
                        <textarea name="replyContent" id="replyContent"></textarea>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card ticketDetails mr-2">
                    <div class="card-body">
                        <div class="row ticketDetailsTitle ml-0 mr-0">
                            <h3>Ticket Details:</h3>
                        </div>
                        <div class="form-group row mb-0 mt-2">
                            <div class="col-6">
                                <label for="ticketClient" class="ticketSelect">Client:</label>
                                <div class="input-group">
                                    <select name="ticketClient" class="form-control ticketInput">
                                    <?php  
                                        foreach ($clients as $client) 
                                        {
                                    ?>
                                        <option value="<?php echo $client->ID; ?>"><?php echo $client->name ?></option>
                                    <?php
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-0 mt-2">
                            <div class="col-6">
                                <label for="ticketCategory" class="ticketSelect">Category:</label>
                                <div class="input-group">
                                    <select name="ticketCategory" class="form-control ticketInput">
                                    <?php  
                                        foreach ($categories as $category) 
                                        {
                                    ?>
                                        <option value="<?php echo $category->ID; ?>"><?php echo $category->name ?></option>
                                    <?php
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-0 mt-2">
                            <div class="col-6">
                                <label for="ticketStatus" class="ticketSelect">Status:</label>
                                <div class="input-group">
                                    <select name="ticketStatus" class="form-control ticketInput">
                                    <?php  
                                        foreach ($statuses as $status) 
                                        {
                                    ?>
                                        <option value="<?php echo $status->ID; ?>"><?php echo $status->name ?></option>
                                    <?php
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-0 mt-2">
                            <div class="col-6">
                                <label for="ticketPriority" class="ticketSelect">Priority:</label>
                                <div class="input-group">
                                    <select name="ticketPriority" class="form-control ticketInput">
                                    <?php  
                                        foreach ($priorities as $priority) 
                                        {
                                    ?>
                                        <option value="<?php echo $priority->ID; ?>"><?php echo $priority->name ?></option>
                                    <?php
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-0 mt-2">
                            <div class="col-6">
                                <label for="ticketHandler" class="ticketSelect">Agent:</label>
                                <div class="input-group">
                                    <select name="ticketHandler" class="form-control ticketInput">
                                        <option value="0">Unassigned</option>
                                    <?php  
                                        foreach ($agents as $agent) 
                                        {
                                    ?>
                                        <option value="<?php echo $agent->ID; ?>"><?php echo $agent->name ?></option>
                                    <?php
                                        }
                                    ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        $("#portalNavItem").click(function()
        {
            $(".navCurrent").removeClass("navCurrent");
            $("#portalNavItem").addClass("navCurrent");
            $("#portalTab").removeClass("hidden");
            $("#dashboardTab").addClass("hidden");
            $("#workflowTab").addClass("hidden");
            $("#libraryTab").addClass("hidden");
        });
        $("#dashboardNavItem").click(function()
        {
            $(".navCurrent").removeClass("navCurrent");
            $("#dashboardNavItem").addClass("navCurrent");
            $("#portalTab").addClass("hidden");
            $("#dashboardTab").removeClass("hidden");
            $("#workflowTab").addClass("hidden");
            $("#libraryTab").addClass("hidden");
        });
        $("#workflowNavItem").click(function()
        {
            $(".navCurrent").removeClass("navCurrent");
            $("#workflowNavItem").addClass("navCurrent");
            $("#portalTab").addClass("hidden");
            $("#dashboardTab").addClass("hidden");
            $("#workflowTab").removeClass("hidden");
            $("#libraryTab").addClass("hidden");
        });
        $("#libraryNavItem").click(function()
        {
            $(".navCurrent").removeClass("navCurrent");
            $("#libraryNavItem").addClass("navCurrent");
            $("#portalTab").addClass("hidden");
            $("#dashboardTab").addClass("hidden");
            $("#workflowTab").addClass("hidden");
            $("#libraryTab").removeClass("hidden");
        });
    </script>

    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>

    <script>
        $(document).ready(function() 
        {
            if ($(".mce").length > 0) 
            {
                tinymce.init(
                {
                    selector: ".mce",
                    theme: "modern",
                    readonly: 1,
                    menubar: false,         
                    statusbar: false,
                    toolbar: false,
                    plugins: ["autoresize"],
                    autoresize_bottom_margin: 5
                });
            }
            tinymce.init(
            {
                selector: "textarea#replyContent",
                theme: "modern",      
                statusbar: false,
                height: 250,
                plugins: [
                    "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                    "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                    "save table contextmenu directionality emoticons template paste textcolor"
                ],
                toolbar: "insertfile undo redo | styleselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent "
            });
        });

        function setMCE ()
        {
            tinymce.init(
            {
                selector: ".mce",
                theme: "modern",
                readonly: 1,
                menubar: false,         
                statusbar: false,
                toolbar: false,
                plugins: ["autoresize"],
                autoresize_bottom_margin: 5
            });
        }
    </script>
</body>