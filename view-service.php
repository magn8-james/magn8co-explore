<?php 
    include 'load-hub.php'; 
    include 'send-email.php';
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);
    
    $icon_path = 'assets/images/magn8-favicon.png';
    $title = 'Magn8 Hub | powered by magn8';

    $id = $_GET['id'];

    if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateTicketDetails'])
    {
        $newTitle = addslashes($_POST['title']);
        $updated = $scdb->query("UPDATE supportTickets SET title = '" . $newTitle . "', clientID = " . $_POST['ticketClient'] . ", categoryID = " . $_POST['ticketCategory'] . ", statusID = " . $_POST['ticketStatus'] . ", priorityID = " . $_POST['ticketPriority'] . ", handlerID = " . $_POST['ticketHandler'] . " WHERE ID = " . $id . ";");
        if ($_POST['ticketStatus'] == 6 && $ticket->public == 1)
        {
            sendSupportCompleteEmail($ticket->clientID, $ticket->userID);
        }
        header("Location: view-ticket.php?id=" . $id);
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['deleteTicket'])
    {
        $updated = $scdb->query("DELETE FROM supportTickets WHERE ID = " . $id . ";");
        header("Location: hub.php?tab=workflowTab");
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
	<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
	<link href="dist/css/style.min.css" rel="stylesheet">
    <link href="dist/css/hub.css" rel="stylesheet">
</head>
<body>
    <div class="hubNav">
        <img src="assets/images/system-logo.jpg" alt="Magn8 Logo">
        <div class="navItems">
            <a href="hub.php" class="navItem" id="portalNavItem">Portal</a>
            <a href="hub.php" class="navItem" id="dashboardNavItem">Dashboard</a>
            <a href="hub.php" class="navItem" id="workflowNavItem">Workflow</a>
            <a href="hub.php" class="navItem" id="calendarNavItem">Calendar</a>
            <a href="hub.php" class="navItem" id="libraryNavItem">Library</a>
            <a href="hub.php" class="navItem navCurrent" id="structureNavItem">Structure</a>
        </div>
    </div>

    <div class="row mt-2 ml-2">
        <div class="col-12">
            <h2><span class="hubAbbr"><?php echo "Funders"; ?></span></h2>
        </div>
    </div>

    <div class="row mt-2 ml-2">
        <div class="col-8 cardList">
            <div class="row portalCard ticket">
                <div class="col-5">
                    <div class="pcTitle">
                        <?php echo "funders.php"; ?>
                    </div>
                </div>
                <div class="col-7 ticketDropdowns">
                    <div class="pcTitle w-auto">
                        <span class="hubAbbr px-2 py-1"><i class="fas fa-table"></i> <?php echo 3; ?></span>
                    </div>
                    <div class="pcTitle w-auto">
                        <span class="hubAbbr px-2 py-1"><i class="fas fa-layer-group"></i> <?php echo 2; ?></span>
                    </div>
                    <a href="edit-file.php?id=<?php echo $ticket->ID; ?>" class="pcButton ticketBtn"><i class="fas fa-lg fa-clipboard-list"></i> &nbsp; <strong>Edit File</strong></a>
                    <a href="remove-file.php?id=<?php echo $ticket->ID; ?>" class="pcButton ticketBtn btn-danger"><i class="fas fa-lg fa-trash"></i> &nbsp; <strong>Remove File</strong></a>
                </div>
            </div>

            <div class="row portalCard ticket">
                <div class="col-5">
                    <div class="pcTitle" style="color: red;">
                        <?php echo "view-funder.php"; ?>
                    </div>
                </div>
                <div class="col-7 ticketDropdowns">
                    <div class="pcTitle w-auto">
                        <span class="hubAbbr px-2 py-1"><i class="fas fa-table"></i> <?php echo 2; ?></span>
                    </div>
                    <div class="pcTitle w-auto">
                        <span class="hubAbbr px-2 py-1"><i class="fas fa-layer-group"></i> <?php echo 0; ?></span>
                    </div>
                    <a href="edit-file.php?id=<?php echo $ticket->ID; ?>" class="pcButton ticketBtn"><i class="fas fa-lg fa-clipboard-list"></i> &nbsp; <strong>Edit File</strong></a>
                    <a href="remove-file.php?id=<?php echo $ticket->ID; ?>" class="pcButton ticketBtn btn-danger"><i class="fas fa-lg fa-trash"></i> &nbsp; <strong>Remove File</strong></a>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Folder Details:</h3>
                    </div>
                    <div class="form-group row mb-0 mt-2">
                        <div class="col-6">
                            <label class="ticketSelect">Files:</label>
                            <div class="input-group">
                                <input type="text" class="form-control ticketInput" value="<?php echo 2; ?>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0 mt-2">
                        <div class="col-6">
                            <label class="ticketSelect">Tables:</label>
                            <div class="input-group">
                                <input type="text" class="form-control ticketInput" value="<?php echo 5; ?>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0 mt-2">
                        <div class="col-6">
                            <label class="ticketSelect">Client Variations:</label>
                            <div class="input-group">
                                <input type="text" class="form-control ticketInput" value="2" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Clients:</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(".navItem").click(function(e)
        {
            let newName = $(e.target).attr('id');
            setPage(newName);
        });

        function setPage (pageName) 
        {
            $.ajax(
            {
                url:"setHubPage.php",
                type:'post',
                data:
                {
                    pageName: pageName
                }
            });
        };
    </script>

    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>
	<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>

    <script>
        $(function () {
            $('.dropify').dropify();

        });
	</script>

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