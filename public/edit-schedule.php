<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php'; 

$sid = isset($_GET['id']) ? $_GET['id'] : 0;

// Initialize default values
$existingSessions = array();
$existingDays = 1; // Default to at least 1 day
$schedule = (object)[
    'title' => '',
    'length' => 1,
    'sessions' => ''
];

if ($sid != 0)
{
    $scheduleRow = $scdb->get_row("SELECT * FROM schedules WHERE ID = '" . $sid . "';");
    if ($scheduleRow) {
        $schedule = $scheduleRow;
        $existingSessions = unserialize($schedule->sessions);
        $existingDays = 0;
        foreach($existingSessions as $session)
        {
            $existingDays = $session->dayNumber > $existingDays ? $session->dayNumber : $existingDays;
        }
        // If no sessions exist, use the schedule length as the number of days
        if ($existingDays == 0) {
            $existingDays = $schedule->length;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['editSchedule'] == 'editSchedule')
{
    $names = isset($_POST['name']) ? $_POST['name'] : "";
    $dayNumbers = isset($_POST['dayNumber']) ? $_POST['dayNumber'] : "";
    $startTimes = isset($_POST['startTime']) ? $_POST['startTime'] : "";
    $endTimes = isset($_POST['endTime']) ? $_POST['endTime'] : "";
    $sessions = array();
    for ($i = 0; $i < count($names); $i++)
    {
        $session = (object)
        [
            "name" => $names[$i],
            "dayNumber" => $dayNumbers[$i],
            "startTime" => $startTimes[$i],
            "endTime" => $endTimes[$i]
        ];
        array_push($sessions, $session);
    }

    if ($sid != 0)
    {
        $updateArgs = 
        [
            'title' => $_POST['scheduleTitle'],
            'length' => $_POST['scheduleLength'],
            'sessions' => $sessions
        ];
        
        $conditions = 
        [
            'ID' => $sid
        ];
        
        $updated = simpleUpdate('schedules', $updateArgs, $conditions);
    }
    else
    {
        $insertArgs = 
        [
            'title' => $_POST['scheduleTitle'],
            'length' => $_POST['scheduleLength'],
            'sessions' => $sessions
        ];
        
        $inserted = simpleInsert('schedules', $insertArgs);
    }
    header("Location: schedules.php");
}

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Testing</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Schedule");
                    close_breadcrumbs();
                ?>

				<!--- PAGE CONTENT --->
				<form method="post" class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Schedule</h4>
                                <hr class="mt-2 mb-0">
                                <div id="scheduleDisplay">
                                    <?php
                                        for($i = 0; $i < $existingDays; $i++)
                                        {
                                    ?>
                                            <div class="row py-2 groupRow">
                                                <div class="col-9 align-self-center"><strong>Day <?php echo $i + 1; ?>:</strong></div>
                                                <div class="col-3">
                                                    <button type="button" class="btn btn-block btn-success addField" id="day_<?php echo $i + 1; ?>">Add Session</button>
                                                </div>
                                    <?php
                                                foreach($existingSessions as $session)
                                                {
                                                    if ($session->dayNumber == $i + 1)
                                                    {
                                    ?>
                                                        <div class="row fieldRow w-100 pt-2 mx-0">
                                                            <div class="col-6">
                                                                <input type="text" class="form-control fieldName" name="name[]" value="<?php echo htmlspecialchars($session->name); ?>" placeholder="Session Name...">
                                                                <input type="text" class="hidden" name="dayNumber[]" value="<?php echo $i + 1; ?>" hidden>
                                                            </div>
                                                            <div class="col-2">
                                                                <input type="time" name="startTime[]" value="<?php echo htmlspecialchars($session->startTime); ?>" class="form-control">
                                                            </div>
                                                            <div class="col-2">
                                                                <input type="time" name="endTime[]" value="<?php echo htmlspecialchars($session->endTime); ?>" class="form-control">
                                                            </div>
                                                            <div class="col-2">
                                                                <button type="button" class="btn btn-block btn-danger removeSession">Remove</button>
                                                            </div>
                                                        </div>
                                    <?php
                                                    }
                                                }
                                    ?>
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title mb-2">Schedule Details</h4>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 align-self-center"><strong>Schedule Title:</strong></div>
                                    <div class="col-6">
                                        <input type="text" class="form-control" name="scheduleTitle" value="<?php echo htmlspecialchars($schedule->title); ?>" placeholder="Schedule Title...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-6 align-self-center"><strong>Schedule Length:</strong></div>
                                    <div class="col-6">
                                        <input type="number" step="1" min="1" max="31" class="form-control" name="scheduleLength" id="scheduleLength" value="<?php echo $schedule->length; ?>" placeholder="Length in days">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2 mx-0">
                                    <div class="col-6 pl-0">
                                        <button type="submit" class="btn btn-block btn-success" name="editSchedule" value="editSchedule">Save Schedule</button>
                                    </div>
                                    <div class="col-6 pr-0">
                                        <a href="schedules.php"><button type="button" class="btn btn-block btn-info">Cancel</button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <script>
                    $("#scheduleLength").change(function ()
                    {
                        let newLength = parseInt($(this).val());
                        
                        if (newLength > 31)
                        {
                            newLength = 31;
                            $(this).val(31);
                        }
                        else if (newLength < 1)
                        {
                            newLength = 1;
                            $(this).val(1);
                        }

                        let currentDays = $("#scheduleDisplay .groupRow").length;
                        
                        if (currentDays < newLength)
                        {
                            let newDays = newLength - currentDays;
                            for(let i = 0; i < newDays; i++)
                            {
                                let dayNumber = currentDays + i + 1;
                                let newGroup = `
                                    <div class="row py-2 groupRow">
                                        <div class="col-9 align-self-center"><strong>Day ${dayNumber}:</strong></div>
                                        <div class="col-3">
                                            <button type="button" class="btn btn-block btn-success addField" id="day_${dayNumber}">Add Session</button>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                `;
                                $("#scheduleDisplay").append(newGroup);
                            }
                        }
                        else if (currentDays > newLength)
                        {
                            let removeDays = currentDays - newLength;
                            for(let i = 0; i < removeDays; i++)
                            {
                                $("#scheduleDisplay").find(".groupRow:last").next("hr").remove(); // Remove the hr first
                                $("#scheduleDisplay").find(".groupRow:last").remove(); // Then remove the group
                            }
                        }
                    });

                    $(document).on("click", ".addField", function ()
                    {
                        let dayNumber = $(this).attr('id').split("_")[1];
                        let newField = `
                            <div class="row fieldRow w-100 pt-2 mx-0">
                                <div class="col-6">
                                    <input type="text" class="form-control fieldName" name="name[]" placeholder="Session Name...">
                                    <input type="text" class="hidden" name="dayNumber[]" value="${dayNumber}" hidden>
                                </div>
                                <div class="col-2">
                                    <input type="time" name="startTime[]" class="form-control">
                                </div>
                                <div class="col-2">
                                    <input type="time" name="endTime[]" class="form-control">
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-block btn-danger removeSession">Remove</button>
                                </div>
                            </div>
                        `;
                        $(this).parent().parent().append(newField);
                    });

                    $(document).on("click", ".removeSession", function ()
                    {
                        $(this).parent().parent().remove();
                    });
                </script>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
        </footer>
    </div>

    <!-- All Jquery -->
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
    <!-- This page plugins -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script>
    	$(function() {
			$('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
		});
    	$(function() {
			$('#example2').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
		});
    </script>
</body>
</html>