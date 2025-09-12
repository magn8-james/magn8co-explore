<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerID = $scdb->get_var("SELECT learnerID FROM learner_accounts WHERE ID = " . $lid);
$course = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$courseID = $course->courseID;

$sessions = $scdb->get_results("SELECT * FROM eps_cohort_sessions WHERE cohortID = '" . $course->cohortID . "';");

?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between">Sessions</h4>
                <table id="sessionsTable" class="table display table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Type</th>
                            <th>Start Time</th>
                            <th>Length</th>
                            <th>Tutor</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            foreach ($sessions as $session) 
                            {
                                $excluded = @unserialize($session->excluded);
                                if (!is_array($excluded)) 
                                {
                                    $excluded = [];
                                }

                                if (in_array($lid, $excluded)) 
                                {
                                    continue;
                                }

                                $mark = $scdb->get_var("SELECT mark FROM eps_cohort_registers WHERE sessionID = '" . $session->ID . "' AND learnerID = '" . $learnerID . "';");
                                if (!isset($mark))
                                {
                                    $mark = "Upcoming";
                                }

                                $type = $scdb->get_var("SELECT name FROM eps_session_types WHERE ID = '" . $session->type . "';");
                                $tutor = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $session->tutor . "';");

                                $hours = floor($session->length / 4);
                                $minutes = ($session->length % 4) * 15;

                                $hourPlural = $hours != 1 ? "s" : "";
                                $hourText = $hours > 0 ? " Hour" . $hourPlural . " " : "";
                                $minuteText = $minutes > 0 ? " Minutes" : "";
                                $hours = $hours != 0 ? $hours : "";
                                $minutes = $minutes != 0 ? $minutes : "";
                        ?>
                                <tr>
                                    <td><?php echo $session->title; ?></td>
                                    <td><?php echo $type; ?></td>
                                    <td><?php echo date("jS M Y H:i", $session->startTime); ?></td>
                                    <td><?php echo $hours . $hourText . $minutes . $minuteText; ?></td>
                                    <td><?php echo $tutor ? $tutor->firstName . " " . $tutor->lastName : "Unknown Tutor" ?></td>
                                    <td><?php echo $session->description; ?></td>
                                    <td><?php echo $mark; ?></td>
                                </tr>
                        <?php
                            } 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $('#sessionsTable').DataTable(
    {
        "order": 
        [
            [0, 'asc']
        ],
        "displayLength": 25
    });
</script>