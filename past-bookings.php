<?php
    include 'load.php'; 
    //error_reporting(E_ALL);
    //ini_set("display_errors", 1);

    $today = date('Y-m-d');

    $tutor = $auid;
    $where = "WHERE userID = " . $tutor;
    $whereMultiple = "AND";

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['viewAs'] == 'viewAs')
    {
        $tutor = isset($_POST['tutor']) ? $_POST['tutor'] : $auid;

        if ($tutor != "all")
        {
            $where = "WHERE userID = " . $tutor;
            $whereMultiple = "AND";
        }
        else
        {
            $where = "";
            $whereMultiple = "WHERE";
        }
    }

    get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php 
    get_header_end();
?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">View Past Bookings</p>
    </div>
</div>

<div id="main-wrapper">
    <?php 
    get_topbar();
    get_leftbar();
    ?>
    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="row page-titles">
                <!--- BREADCUMBS --->
                <div class="col-md-5 align-self-center">
                    <h2 class="text-themecolor w600">View Past Bookings</h2>
                </div>
                <div class="col-md-7 align-self-center text-right">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active">View Past Bookings</li>
                        </ol>
                    </div>
                </div>
            </div> 
            
            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-sm-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title row mx-0 justify-content-between">
                                <div>
                                    <i class="fas fa-calendar mr-3"></i>All Previous Bookings
                                </div>
                                <i class="fas fa-level-down-alt align-items-right px-2" id="previousBookings" style="cursor: pointer;"></i>
                            </h4>
                            <table class="table display table-bordered table-striped mt-2 hidden" id="viewPrevious">
                                <thead>
                                    <tr>
                                        <th>Learner Name</th>
                                        <th>Email</th>
                                        <th>Tel</th>
                                        <th>Duration</th>
                                        <th>Date</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Booking Comment</th>
                                        <?php
                                            if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                            {
                                        ?>
                                                <th>Agent</th>
                                        <?php
                                            }
                                        ?>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $previousConfirmed = $scdb->get_results("SELECT * FROM confirmed_bookings " . $where . " " . $whereMultiple . " date < '" . $today . "' ORDER BY date DESC;");
                                        foreach ($previousConfirmed as $pv)
                                        {
                                            $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $pv->learnerID . "';");
                                            $booking = $scdb->get_row("SELECT userID, sessionLength, comments FROM bookings WHERE ID = '" . $pv->bid . "';");
                                            $date = new DateTime ($pv->date);
                                            $date = $date->format('d/m/Y');
                                            $hours = floor($booking->sessionLength / 60);
                                            $mins = $booking->sessionLength % 60;
                                            if ($hours > 0)
                                            {
                                                $duration = $hours . " hour(s), " . $mins . " minutes";
                                            }
                                            else
                                            {
                                                $duration = $mins . " minutes";
                                            }
                                            $startTime = date('H:i', strtotime($pv->startTime));
                                            $endTime = date('H:i', strtotime($pv->endTime));
                                    ?>
                                            <tr>
                                                <td><a href="get-learner.php?id=<?php echo $pv->learnerID; ?>"><?php echo $learner->firstName . " " . $learner->lastName; ?></a></td>
                                                <td><?php echo $learner->emailAddress; ?></td>
                                                <td><?php echo $learner->tel; ?></td>
                                                <td><?php echo $duration; ?></td>
                                                <td><?php echo $date; ?></td>
                                                <td><?php echo $startTime; ?></td>
                                                <td><?php echo $endTime; ?></td>
                                                <td><?php echo $booking->comments; ?></td>
                                                <?php
                                                    if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                                    {
                                                        $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
                                                        $agent = $agent->firstName . " " . $agent->lastName;
                                                ?>
                                                        <td><?php echo $agent; ?></td>
                                                <?php
                                                    }
                                                ?>
                                                <td align=center style="vertical-align: middle;"><a href="#" data-bid="<?php echo $pv->bid; ?>" data-lid="<?php echo $pv->learnerID; ?>" data-type="previous" data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a></td>
                                            </tr>
                                    <?php
                                        }
                                    ?>
                                    <?php
                                        $previousManual = $scdb->get_results("SELECT * FROM manual_bookings " . $where . " " . $whereMultiple . " date < '" . $today . "' ORDER BY date DESC;");
                                        foreach ($previousManual as $pv)
                                        {
                                            $booking = $scdb->get_row("SELECT userID, learnerID, sessionLength, comments FROM bookings WHERE ID = '" . $pv->bid . "';");
                                            $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $booking->learnerID . "';");
                                            $date = new DateTime ($pv->date);
                                            $date = $date->format('d/m/Y');
                                            $hours = floor($booking->sessionLength / 60);
                                            $mins = $booking->sessionLength % 60;
                                            if ($hours > 0)
                                            {
                                                $duration = $hours . " hour(s), " . $mins . " minutes";
                                            }
                                            else
                                            {
                                                $duration = $mins . " minutes";
                                            }
                                            $startTime = date('H:i', strtotime($pv->startTime));
                                            $endTime = date('H:i', strtotime($pv->endTime));
                                    ?>
                                            <tr>
                                                <td><a href="get-learner.php?id=<?php echo $booking->learnerID; ?>"><?php echo $learner->firstName . " " . $learner->lastName; ?></a></td>
                                                <td><?php echo $learner->emailAddress; ?></td>
                                                <td><?php echo $learner->tel; ?></td>
                                                <td><?php echo $duration; ?></td>
                                                <td><?php echo $date; ?></td>
                                                <td><?php echo $startTime; ?></td>
                                                <td><?php echo $endTime; ?></td>
                                                <td><?php echo $booking->comments; ?></td>
                                                <?php
                                                    if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                                    {
                                                        $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
                                                        $agent = $agent->firstName . " " . $agent->lastName;
                                                ?>
                                                        <td><?php echo $agent; ?></td>
                                                <?php
                                                    }
                                                ?>
                                                <td align=center style="vertical-align: middle;"><a href="#" data-bid="<?php echo $pv->bid; ?>" data-lid="<?php echo $booking->learnerID; ?>" data-type="previous" data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a></td>
                                            </tr>
                                    <?php
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <script>
                            $('#previousBookings').on('click', function()
                            {
                                if ($('#viewPrevious').hasClass('hidden'))
                                {
                                    $('#viewPrevious').removeClass('hidden');
                                }
                                else
                                {
                                    $('#viewPrevious').addClass('hidden');
                                }
                            });
                        </script>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title row mx-0 justify-content-between">
                                <div>
                                    <i class="fas fa-calendar mr-3"></i>Attended Bookings
                                </div>
                                <i class="fas fa-level-down-alt align-items-right px-2" id="attendedBookings" style="cursor: pointer;"></i>
                            </h4>
                            <table class="table display table-bordered table-striped mt-2 hidden" id="viewAttended">
                                <thead>
                                    <tr>
                                        <th>Learner Name</th>
                                        <th>Email</th>
                                        <th>Tel</th>
                                        <th>Duration</th>
                                        <th>Date</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Booking Comment</th>
                                        <?php
                                            if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                            {
                                        ?>
                                                <th>Agent</th>
                                        <?php
                                            }
                                        ?>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $previous = $scdb->get_results("SELECT * FROM confirmed_bookings " . $where . " " . $whereMultiple . " date < '" . $today . "' AND attended = 1 ORDER BY date DESC;");
                                        foreach ($previous as $pv)
                                        {
                                            $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $pv->learnerID . "';");
                                            $booking = $scdb->get_row("SELECT userID, sessionLength, comments FROM bookings WHERE ID = '" . $pv->bid . "';");
                                            $date = new DateTime ($pv->date);
                                            $date = $date->format('d/m/Y');
                                            $hours = floor($booking->sessionLength / 60);
                                            $mins = $booking->sessionLength % 60;
                                            if ($hours > 0)
                                            {
                                                $duration = $hours . " hour(s), " . $mins . " minutes";
                                            }
                                            else
                                            {
                                                $duration = $mins . " minutes";
                                            }
                                            $startTime = date('H:i', strtotime($pv->startTime));
                                            $endTime = date('H:i', strtotime($pv->endTime));
                                    ?>
                                            <tr>
                                                <td><a href="get-learner.php?id=<?php echo $pv->learnerID; ?>"><?php echo $learner->firstName . " " . $learner->lastName; ?></a></td>
                                                <td><?php echo $learner->emailAddress; ?></td>
                                                <td><?php echo $learner->tel; ?></td>
                                                <td><?php echo $duration; ?></td>
                                                <td><?php echo $date; ?></td>
                                                <td><?php echo $startTime; ?></td>
                                                <td><?php echo $endTime; ?></td>
                                                <td><?php echo $booking->comments; ?></td>
                                                <?php
                                                    if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                                    {
                                                        $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
                                                        $agent = $agent->firstName . " " . $agent->lastName;
                                                ?>
                                                        <td><?php echo $agent; ?></td>
                                                <?php
                                                    }
                                                ?>
                                                <td align=center style="vertical-align: middle;"><a href="#" data-bid="<?php echo $pv->bid; ?>" data-lid="<?php echo $pv->learnerID; ?>" data-type="previous" data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a></td>
                                            </tr>
                                    <?php
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <script>
                            $('#attendedBookings').on('click', function()
                            {
                                if ($('#viewAttended').hasClass('hidden'))
                                {
                                    $('#viewAttended').removeClass('hidden');
                                }
                                else
                                {
                                    $('#viewAttended').addClass('hidden');
                                }
                            });
                        </script>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title row mx-0 justify-content-between">
                                <div>
                                    <i class="fas fa-calendar mr-3"></i>Unattended Bookings
                                </div>
                                <i class="fas fa-level-down-alt align-items-right px-2" id="unattendedBookings" style="cursor: pointer;"></i>
                            </h4>
                            <table class="table display table-bordered table-striped mt-2 hidden" id="viewUnattended">
                                <thead>
                                    <tr>
                                        <th>Learner Name</th>
                                        <th>Email</th>
                                        <th>Tel</th>
                                        <th>Duration</th>
                                        <th>Date</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Booking Comment</th>
                                        <?php
                                            if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                            {
                                        ?>
                                                <th>Agent</th>
                                        <?php
                                            }
                                        ?>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $previous = $scdb->get_results("SELECT * FROM confirmed_bookings " . $where . " " . $whereMultiple . " date < '" . $today . "' AND attended = 0 ORDER BY date DESC;");
                                        foreach ($previous as $pv)
                                        {
                                            $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $pv->learnerID . "';");
                                            $booking = $scdb->get_row("SELECT userID, sessionLength, comments FROM bookings WHERE ID = '" . $pv->bid . "';");
                                            $date = new DateTime ($pv->date);
                                            $date = $date->format('d/m/Y');
                                            $hours = floor($booking->sessionLength / 60);
                                            $mins = $booking->sessionLength % 60;
                                            if ($hours > 0)
                                            {
                                                $duration = $hours . " hour(s), " . $mins . " minutes";
                                            }
                                            else
                                            {
                                                $duration = $mins . " minutes";
                                            }
                                            $startTime = date('H:i', strtotime($pv->startTime));
                                            $endTime = date('H:i', strtotime($pv->endTime));
                                    ?>
                                            <tr>
                                                <td><a href="get-learner.php?id=<?php echo $pv->learnerID; ?>"><?php echo $learner->firstName . " " . $learner->lastName; ?></a></td>
                                                <td><?php echo $learner->emailAddress; ?></td>
                                                <td><?php echo $learner->tel; ?></td>
                                                <td><?php echo $duration; ?></td>
                                                <td><?php echo $date; ?></td>
                                                <td><?php echo $startTime; ?></td>
                                                <td><?php echo $endTime; ?></td>
                                                <td><?php echo $booking->comments; ?></td>
                                                <?php
                                                    if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                                    {
                                                        $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
                                                        $agent = $agent->firstName . " " . $agent->lastName;
                                                ?>
                                                        <td><?php echo $agent; ?></td>
                                                <?php
                                                    }
                                                ?>
                                                <td align=center style="vertical-align: middle;"><a href="#" data-bid="<?php echo $pv->bid; ?>" data-lid="<?php echo $pv->learnerID; ?>" data-type="previous" data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a></td>
                                            </tr>
                                    <?php
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <script>
                            $('#unattendedBookings').on('click', function()
                            {
                                if ($('#viewUnattended').hasClass('hidden'))
                                {
                                    $('#viewUnattended').removeClass('hidden');
                                }
                                else
                                {
                                    $('#viewUnattended').addClass('hidden');
                                }
                            });
                        </script>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title row mx-0 justify-content-between">
                                <div>
                                    <i class="fas fa-calendar mr-3"></i>Cancelled Bookings
                                </div>
                                <i class="fas fa-level-down-alt align-items-right px-2" id="cancelledBookings" style="cursor: pointer;"></i>
                            </h4>
                            <table class="table display table-bordered table-striped mt-2 hidden" id="viewCancelled">
                                <thead>
                                    <tr>
                                        <th>Learner Name</th>
                                        <th>Email</th>
                                        <th>Tel</th>
                                        <th>Expected Duration</th>
                                        <th>Booking Comment</th>
                                        <?php
                                            if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                            {
                                        ?>
                                                <th>Agent</th>
                                        <?php
                                            }
                                        ?>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                        <?php
                                            $cancelled = $scdb->get_results("SELECT * FROM bookings " . $where . " " . $whereMultiple . " status = 6;");
                                            foreach ($cancelled as $cl)
                                            {
                                                $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $cl->learnerID . "';");
                                                $hours = floor($cl->sessionLength / 60);
                                                $mins = $cl->sessionLength % 60;
                                                if ($hours > 0)
                                                {
                                                    $duration = $hours . " hour(s), " . $mins . " minutes";
                                                }
                                                else
                                                {
                                                    $duration = $mins . " minutes";
                                                }
                                        ?>
                                                <tr>
                                                    <td><a href="get-learner.php?id=<?php echo $cl->learnerID; ?>"><?php echo $learner->firstName . " " . $learner->lastName; ?></a></td>
                                                    <td><?php echo $learner->emailAddress; ?></td>
                                                    <td><?php echo $learner->tel; ?></td>
                                                    <td><?php echo $duration; ?></td>
                                                    <td><?php echo $cl->comments; ?></td>
                                                    <?php
                                                        if (($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10) && $tutor != $auid)
                                                        {
                                                            $agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $cl->userID . "';");
                                                            $agent = $agent->firstName . " " . $agent->lastName;
                                                    ?>
                                                            <td><?php echo $agent; ?></td>
                                                    <?php
                                                        }
                                                    ?>
                                                    <td align=center style="vertical-align: middle;"><a href="#" data-bid="<?php echo $cl->ID; ?>" data-lid="<?php echo $cl->learnerID; ?>" data-type="cancelled" data-view="<?php echo $tutor; ?>"><i class="fas fa-search fa-lg view"></i></a></td>
                                                </tr>
                                        <?php
                                            }
                                        ?>
                                </tbody>
                            </table>
                        </div>
                        <script>
                            $('#cancelledBookings').on('click', function()
                            {
                                if ($('#viewCancelled').hasClass('hidden'))
                                {
                                    $('#viewCancelled').removeClass('hidden');
                                }
                                else
                                {
                                    $('#viewCancelled').addClass('hidden');
                                }
                            });
                        </script>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title row mx-0 justify-content-between">Information</h4>
                            <p><strong>All Previous Bookings</strong><br>All confirmed bookings that have passed their scheduled date.</p>
                            <p><strong>Attended Bookings</strong><br>All confirmed bookings that have passed their scheduled date and marked as attended.</p>
                            <p><strong>Unattended Bookings</strong><br>All confirmed bookings that have passed their scheduled date and not marked as attended.</p>
                            <p><strong>Cancelled Bookings</strong><br>All bookings that have been cancelled.</p>
                        </div>
                    </div>
                    <?php
                        if ($aul == 5 || $aul == 1 || $aul == 6 || $aul == 10)
                        {
                    ?>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title row mx-0 justify-content-between">
                                        <div>
                                            <i class="fas fa-calendar mr-3"></i>View Bookings
                                        </div>
                                        <i class="fas fa-level-down-alt align-items-right px-2" id="viewing" style="cursor: pointer;"></i>
                                    </h4>
                                    <div class="form-group row mt-4 hidden" id="changeViewing">
                                        <div class="col-sm-12">
                                            <form method="POST">
                                                <label for="tutor" class="control-label mb-0"><strong>View Bookings For:</strong></label>
                                                <select name="tutor" class="form-control">
                                                    <?php
                                                        $tutors = $scdb->get_results("SELECT * FROM admin_users");
                                                        foreach ($tutors as $t)
                                                        {
                                                    ?>
                                                            <option value="<?php echo $t->userID; ?>" <?php echo $t->userID == $tutor ? 'selected' : null; ?>><?php echo $t->firstName . " " . $t->lastName; ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                    <option value="all" <?php echo $tutor == "all" ? 'selected' : null; ?>>View All Bookings</option>
                                                </select>
                                                <button type="submit" name="viewAs" value="viewAs" class="btn btn-md btn-success mt-3">View Bookings</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    ?>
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
<script src="dist/js/pca.js"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->
</body>

</html>

<script>
    $('#viewing').on('click', function()
    {
        if ($('#changeViewing').hasClass('hidden'))
        {
            $('#changeViewing').removeClass('hidden');
        }
        else
        {
            $('#changeViewing').addClass('hidden');
        }
    });
</script>

<!-- View Booking Modal -->
<div class="modal fade" id="viewModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">View Booking</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body2 modal-back">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.view').on('click', function() {
        // Extract the data attributes from the clicked element
        var bid = $(this).parent().data('bid');
        var lid = $(this).parent().data('lid');
        var type = $(this).parent().data('type');
        var view = $(this).parent().data('view');
        var page = 'past-bookings';

        // Dynamically load content into the modal
        $('.modal-body2').load('view-booking.php?bid=' + bid + '&lid=' + lid + '&type=' + type + '&viewAs=' + view + '&page=' + page, function() {
            $('#viewModal').modal({
                show: true
            });
        });
    });
</script>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>