<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerID = $scdb->get_var("SELECT learnerID FROM learner_accounts WHERE ID = " . $lid);
$epsCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$learnerCourse = $scdb->get_row("SELECT * FROM learner_courses WHERE epsCourseID = '" . $epsCourse->ID . "';");

?>

<div class="row">
    <div class="col-12">
        <?php
            $table = new simpleTable("learnerTimesheets", "../");
            
            $table->setHeaders(["Requested", "Completed", "Attendance", "GLH", "Status", "View"]);

            $table->setQuery("SELECT * FROM timesheets WHERE learnerCourseID = '" . $learnerCourse->ID . "';");

            $table->setSearchable();
            $table->setFullSort();
            $table->setPageControl();
            $table->setLengthControl();
            $table->setSort(0, "DESC");
            $table->setEmptyText("There are no timesheets that match your criteria");
            $table->setLengthControlText("Timesheet");
            $table->setLengthOptions([0, 10, 25, 50, 100]);
            $table->setRowSelect();

            $table->setRowSelectButtons(
            [
                (object)
                [
                    "title" => "E-Sign",
                    "style" => "success",
                    "filePath" => "inc/esign-timesheet.js"
                ]
            ]);

            $table->setMappings(function ($record) use ($scdb)
            {
                $requestedDate = date("jS M Y", $record->createdAt);
                $completedDate = $record->completedAt != 0 ? date("jS M Y", $record->completedAt) : "Not Completed";

                $attendance = round(($record->presentSessions / $record->totalSessions) * 100, 2);
                $percent = $attendance > 0 ? $attendance . "%" : "0%";

                $missPlural = $record->totalSessions - $record->presentSessions != 1 ? "s" : "";
                $presentPlural = $record->presentSessions != 1 ? "s" : "";

                $attendanceBar = "
                    <div class='taskBar' title='" . ($record->totalSessions - $record->presentSessions) . " Session" . $missPlural . " Missed (" . (100 - $attendance) . "%).'>
                        <div class='taskPercent' style='width: " . $percent . ";' title='" .  $record->presentSessions . " Session" . $presentPlural . " Attended (" . $percent . ").'></div>
                    </div>
                ";

                switch ($record->status) 
                {
                    case 1:
                        $status = "Requested";
                        $statusClass = "statusUploaded";
                        break;
                    case 2:
                        $status = "Signed";
                        $statusClass = "statusAccepted";
                        break;
                    default:
                        $status = "Not Requested";
                        $statusClass = "";
                        break;
                }
                $statusHTML = "<strong class='docStatus " . $statusClass . "'>" . $status . "</strong>";
                $view = "<a href='#' title='View Timesheet' style='margin-right: 15px;' class='viewFile' data-path='" . '/test' . "'><i class='fas fa-search fa-lg'></i></a>";

                return [
                    [$requestedDate, $completedDate, $attendanceBar, $record->glh . " Hours", $statusHTML, $view],
                    [$record->createdAt, $record->completedAt, $record->presentSessions, $record->glh, $status, 1]
                ];
            });

            $table->buildTable();
        ?>
    </div>
</div>

<script>
    $('#timesheetsTable').DataTable(
    {
        "order": 
        [
            [0, 'asc']
        ],
        "displayLength": 25
    });
</script>