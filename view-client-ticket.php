<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php'; 
include 'send-support-email.php';

$ticketID = $_GET['id'];
$ticket = $demodb->get_row("SELECT * FROM supportTickets WHERE ID = " . $ticketID . ";");

$submittedBy = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = " . $ticket->userID . ";");
$submittedOn = date("jS F", $ticket->createdAt);
$status = $demodb->get_row("SELECT name FROM supportPublicStatus WHERE ID = " . $ticket->publicStatus . ";")->name;
$type = $demodb->get_row("SELECT name FROM supportCategories WHERE ID = " . $ticket->categoryID . ";")->name;

$messages = $demodb->get_results("SELECT * FROM supportMessages WHERE ticketID = " . $ticketID . ";");
$childMessages = $demodb->get_results("SELECT * FROM supportMessages AS sm LEFT JOIN supportTickets AS st ON st.ID = sm.ticketID WHERE st.parentID = " . $ticketID . ";");
foreach ($childMessages as $childMessage)
{
    array_push($messages, $childMessage);
}
uasort($messages, function($a, $b) { return $a->ID <=> $b->ID; });

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitMessage'] == "submitMessage")
{
    $inserted = $demodb->insert('supportMessages', [
        'ticketID' => $ticketID,
        'user' => $auid,
        'content' => $_POST['replyContent'],
        'internal' => 0,         
        'timePosted' => time()
    ]);
    sendSupportMessageEmail($ticket->clientID, $ticket->handlerID, $ticketID);
    header("Location: view-client-ticket.php?id=" . $ticketID);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addAttachment'] == 'addAttachment') 
{
    if ($_FILES['fileToUpload1']['size'] > 0)
    {
        $rand = rand(10001,99999);
        move_uploaded_file($_FILES["fileToUpload1"]["tmp_name"], "ticketAttachments/".$rand."_".$fid."_" . $_FILES["fileToUpload1"]["name"]);
        $filename_use = $rand."_".$fid."_".$_FILES["fileToUpload1"]["name"];
        $inserted = $demodb->insert('supportAttachments',
        [
            'ticketID' => $ticketID, 
            'type' => $_POST['fileType'], 
            'name' => $filename_use
        ]);
        header('Location: view-client-ticket.php?id=' . $ticketID);
    }
}

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
	<link rel="stylesheet" href="dist/css/custom.css">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">System Settings</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
			get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    $crumbs = array("Home=index.php", "Support=support.php", "View Ticket");
                    echo get_breadcrumbs($ticket->title, $crumbs); 
                ?> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <form method="POST">
                            <div class="card">
                                <div class="card-body">
                                    <div class="messages">
                                        <?php
                                            foreach ($messages as $key => $message) 
                                            {
                                                if ($message->internal == 1)
                                                {
                                                    $username = $demodb->get_row("SELECT username FROM magn8_accounts WHERE ID = " . $message->user . ";")->username;
                                                }
                                                else
                                                {
                                                    $user = $scdb->get_row("SELECT * FROM admin_users WHERE userID = " . $message->user . ";");
                                                    $username = $user->firstName . " " . $user->lastName;
                                                }
                                        ?>
                                                <hr class="ticketLine mt-2 mb-2">
                                                <div class="ticketMessage" style="background-color: #00000011; border-radius: 5px; border: 1px solid #00000011; overflow: hidden;">
                                                    <div class="messageUser d-flex justify-content-between pt-1" id="message_<?php echo $key; ?>">
                                                        <div class="row pb-1">
                                                            <h3 class="mb-0 ml-3"><?php echo $username; ?></h3>
                                                            <?php 
                                                                if ($message->ticketID != $ticket->ID) 
                                                                {
                                                            ?>
                                                                    <h5 class="mb-0 ml-1 align-self-center"> - merged from #<?php echo $message->ticketID; ?></h5>
                                                            <?php
                                                                }
                                                            ?>
                                                        </div>
                                                        <h6 class="mt-2 mb-0 mr-1"><?php echo gmdate("jS F \a\\t H:i", $message->timePosted); ?></h6>
                                                    </div>
                                                    <div class="messageBody" id="body_<?php echo $key; ?>">
                                                        <textarea class="mce"><?php echo $message->content; ?></textarea>
                                                    </div>
                                                </div>
                                        <?php
                                            }
                                        ?>
                                        <div id="newMessageArea" class="hidden">
                                            <hr class="ticketLine mt-2 mb-2">
                                            <h3>New Message</h3>
                                            <textarea name="replyContent" id="newMessage"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="addMessage" class="btn btn-md btn-info">Add Message</button>
                            <button type="submit" name="submitMessage" id="submitMessage" value="submitMessage" class="btn btn-md btn-info hidden">Submit Message</button>
                        </form>
                        <script>
                            $("#addMessage").click(function ()
                            {
                                $("#newMessageArea").removeClass("hidden");
                                $("#submitMessage").removeClass("hidden");
                                $("#addMessage").addClass("hidden");
                                setMCE();
                            });
                        </script>
					</div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Ticket Details</h3>
                                <div class="form-group row mb-2">
                                    <div class="col-6">
                                        <label for="user" class="col-sm-12 control-label mb-0">Submitted By</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="text" name="user" class="form-control" style="background-color: #FFFFFF;" value="<?php echo $submittedBy->firstName . " " . $submittedBy->lastName;?>" placeholder="Submitted By..." disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-2">
                                    <div class="col-6">
                                        <label for="time" class="col-sm-12 control-label mb-0">Submitted On</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="text" name="time" class="form-control" style="background-color: #FFFFFF;" value="<?php echo $submittedOn;?>" placeholder="Submitted On..." disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-2">
                                    <div class="col-6">
                                        <label for="type" class="col-sm-12 control-label mb-0">Type</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="text" name="type" class="form-control" style="background-color: #FFFFFF;" value="<?php echo $type;?>" placeholder="Type..." disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-2">
                                    <div class="col-6">
                                        <label for="area" class="col-sm-12 control-label mb-0">Area</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="text" name="area" class="form-control" style="background-color: #FFFFFF;" value="<?php echo $ticket->area;?>" placeholder="Area..." disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-2">
                                    <div class="col-6">
                                        <label for="status" class="col-sm-12 control-label mb-0">Status</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="text" name="status" class="form-control" style="background-color: #FFFFFF;" value="<?php echo $status;?>" placeholder="Status..." disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card bg-dark">
                            <div class="card-body">
                                <div class="row justify-content-between ml-0 mr-0">
                                    <h3>Attachments:</h3>
                                    <div>
                                        <button type="button" class="btn btn-md btn-info btn-hub" id="showAttachMenu">Add New</button>
                                    </div>
                                </div>
                                <form method="POST" enctype="multipart/form-data" class="hidden" id="attachMenu">
                                    <div class="form-group row mb-0 mt-2">
                                        <div class="col-6">
                                            <label for="fileType" class="ticketSelect">File Type:</label>
                                            <div class="input-group">
                                                <select name="fileType" class="form-control ticketInput">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="Image">Image</option>
                                                    <option value="PDF">PDF</option>
                                                    <option value="CSV">CSV</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-0 mt-2">
                                        <div class="col-12">
                                            <label for="fileType" class="ticketSelect">Upload File:</label>
                                            <div class="input-group">
                                                <input type="file" name="fileToUpload1" class="dropify">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row col-12">
                                        <button type="submit" name="addAttachment" value="addAttachment" class="btn btn-md btn-success mt-2">Add Attachment</button>
                                        <button type="button" id="hideAttachMenu" class="btn btn-md btn-danger ml-2 mt-2">Cancel</button>
                                    </div>
                                </form>
                                <?php 
                                    $attachments = $demodb->get_results("SELECT * FROM supportAttachments WHERE ticketID = " . $ticketID . ";");
                                    foreach ($attachments as $attachment) 
                                    {
                                ?>
                                        <a href="ticketAttachments/<?php echo $attachment->name; ?>" target="_blank">
                                            <button type="button" class="portalCard ticket mt-2" style="text-align: left;">
                                                <div class="col-12">
                                                    <div class="pcTitle">
                                                        <span class="hubAbbr"><?php echo $attachment->type; ?></span> <?php echo $attachment->name; ?>
                                                    </div>
                                                </div>
                                            </button>
                                        </a>
                                <?php
                                    }
                                ?>
                                <script>
                                    $("#showAttachMenu").click(function()
                                    {
                                        $("#attachMenu").removeClass("hidden");
                                        $("#showAttachMenu").addClass("hidden");
                                    });
                                    $("#hideAttachMenu").click(function()
                                    {
                                        $("#attachMenu").addClass("hidden");
                                        $("#showAttachMenu").removeClass("hidden");
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>

    <script>
        $(function () 
        {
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
                selector: "textarea#newMessage",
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

</html>