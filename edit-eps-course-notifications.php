<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$courseID = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $courseID . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateNotifications'] == 'updateNotifications') 
{
    $notificationIDs = isset($_POST['notificationIDs']) ? $_POST['notificationIDs'] : [];
    $schedules = isset($_POST['schedules']) ? $_POST['schedules'] : [];
    $messageIDs = isset($_POST['messageIDs']) ? $_POST['messageIDs'] : [];

    foreach ($notificationIDs as $key => $notificationID)
    {
        $updated = $scdb->query("UPDATE eps_course_notifications SET days = '" . $schedules[$key] . "', message = '" . $messageIDs[$key] . "' WHERE ID = '" . $notificationID . "';");
    }
}

$notifications = $scdb->get_results("SELECT * FROM eps_course_notifications WHERE courseID = '" . $courseID . "' AND active = '1';");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css"/>
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Edit Notifications</p>
    </div>
</div>

<div id="main-wrapper">
    <?php
        get_topbar();
        get_leftbar();
    ?>
    <div class="page-wrapper">
        <div class="container-fluid">
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Notifications");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <form method="POST" class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Scheduled Notifications</h4>
                            <div class="row py-2">
                                <div class="col-4"><strong>Days Before Session</strong></div>
                                <div class="col-4"><strong>Message Template</strong></div>
                                <div class="col-2"></div>
                                <div class="col-2"><strong>Remove Notification</strong></div>
                            </div>
                            <hr class="my-0">
                            <div id="notifications">
                                <?php 
                                    if ($notifications && count($notifications) >= 1)
                                    {
                                        foreach ($notifications as $notification)
                                        {
                                ?>
                                            <div class="row py-2">
                                                <div class="col-4">
                                                    <input type="number" class="form-control" name="schedules[]" id="<?php echo $notification->ID; ?>_schedule" value="<?php echo $notification->days; ?>" placeholder="Days before...">
                                                    <input type="hidden" name="notificationIDs[]" value="<?php echo $notification->ID; ?>" hidden>
                                                </div>
                                                <div class="col-4">
                                                    <select class="form-control" name="messageIDs[]" id="<?php echo $notification->ID; ?>_message">
                                                        <option value="">--- Select Message ----</option>
                                                        <?php
                                                            $templates = $scdb->get_results("SELECT * FROM emails;");
                                                            foreach ($templates as $template)
                                                            {
                                                        ?>
                                                                <option value="<?php echo $template->ID; ?>" <?php echo $template->ID == $notification->message ? "selected" : null; ?>><?php echo $template->subject; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-2"></div>
                                                <div class="col-2">
                                                    <button type="button" class="btn btn-block btn-danger delNotification" id="<?php echo $notification->ID; ?>_removeNotification">Remove</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                <?php
                                        }
                                    }
                                    else
                                    {
                                ?>
                                        <div class="row justify-content-center py-2">
                                            <strong>This course does not have any default session notifications.</strong>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
                            </div>
                            <button type="button" class="btn btn-md btn-success mt-2" id="addNotification">Add Notification</button>
                        </div>

                        <script>
                            $("#addNotification").click(function ()
                            {
                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'add-eps-course-notification.php',
                                    data: 
                                    {
                                        courseID: <?php echo $courseID; ?>
                                    },
                                    success: function(notificationID) 
                                    {
                                        $("#notifications").append(`
                                            <div class="row py-2">
                                                <div class="col-4">
                                                    <input type="number" class="form-control" name="schedules[]" id="${notificationID}_schedule" value="7" placeholder="Days before...">
                                                    <input type="hidden" name="notificationIDs[]" value="${notificationID}" hidden>
                                                </div>
                                                <div class="col-4">
                                                    <select class="form-control" name="messageIDs[]" id="${notificationID}_message">
                                                        <option value="">--- Select Message ----</option>
                                                        <?php
                                                            foreach ($templates as $template)
                                                            {
                                                                echo "<option value='" . $template->ID . "'>" . $template->subject . "</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-2"></div>
                                                <div class="col-2">
                                                    <button type="button" class="btn btn-block btn-danger delNotification" id="${notificationID}_removeNotification">Remove</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        `);
                                    }
                                });
                            });

                            $(document).on("click", ".delNotification", function ()
                            {
                                let notificationID = $(this).attr("id").split("_")[0];
                                let notification = $(this).parent().parent();
                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'del-eps-course-notification.php',
                                    data: 
                                    {
                                        notificationID: notificationID
                                    },
                                    success: function(data) 
                                    {
                                        $(notification).next().remove();
                                        $(notification).remove();
                                    }
                                });
                            });
                        </script>
                    </div>
                    <div class="form-group row mb-5">
                        <div class="col-sm-9">
                            <button type="submit" class="btn btn-success btn-md" name="updateNotifications" value="updateNotifications">Update Notifications</button>
                            <a href="view-eps-course.php?ccid=<?php echo $courseID; ?>">
                                <button type="button" class="btn btn-secondary btn-md ml-1">Cancel</button>
                            </a>
                        </div>
                    </div>
                </form>
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Course Details</h4>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4">
                                    <strong>Title</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <?php echo $course->courseName; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4">
                                    <strong>Description</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <?php echo $course->courseDescription != "" ? $course->courseDescription : "No Description"; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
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
<script src="dist/js/pca.js"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->

<script src="assets/node_modules/tinymce/tinymce.min.js"></script>

<script>
    $(document).ready(function() 
    {
        tinymce.init(
        {
            selector: "textarea#taskDescription",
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
</script>
</body>

</html>