<?php
include 'validate.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
session_start();

$userID = $details->userID;

$booking = $scdb->get_row("SELECT sessionLength FROM bookings WHERE ID = '" . $bid . "';");
$booker = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $userID . "';");
$agent = $booker->firstName . " " . $booker->lastName;

$hours = floor($details->sessionLength / 60);
$mins = $details->sessionLength % 60;
if ($hours > 0)
{
    $duration = $hours . " hour(s), " . $mins . " minutes";
}
else
{
    $duration = $mins . " minutes";
}

$availability = $scdb->get_row("SELECT * FROM tutor_availability WHERE userID = '" . $userID . "';");
    
$availableDays = [];
if ($availability->mon == 1)
{
    array_push($availableDays, 'Monday');
}
if ($availability->tue == 1)
{
    array_push($availableDays, 'Tuesday');
}
if ($availability->wed == 1)
{
    array_push($availableDays, 'Wednesday');
}
if ($availability->thu == 1)
{
    array_push($availableDays, 'Thursday');
}
if ($availability->fri == 1)
{
    array_push($availableDays, 'Friday');
}
$availableDates = getAvailableDates($availableDays);

$timeFrames = $scdb->get_results("SELECT * FROM tutor_availability_times WHERE userID = '" . $userID . "';");
$today = date('Y-m-d');
$confirmedBookings = $scdb->get_results("SELECT * FROM confirmed_bookings WHERE userID = '" . $userID . "' AND date > '" . $today . "';");
$manualBookings = $scdb->get_results("SELECT * FROM manual_bookings WHERE userID = '" . $userID . "' AND date > '" . $today . "';");

$dayTimes = [];
foreach($timeFrames as $tf) {
    $timeSlots = [];
    
    // Convert fromTime and tillTime to DateTime objects
    $startTime = new DateTime($tf->fromTime);
    $endTime = new DateTime($tf->tillTime);

    // Round up startTime to the next 15-minute interval if it's not already on one
    $minutes = (int)$startTime->format('i');
    $modMinutes = $minutes % 15;

    if ($modMinutes !== 0) {
        $minutesToAdd = 15 - $modMinutes;
        $startTime->add(new DateInterval('PT' . $minutesToAdd . 'M'));
    }

    // Loop through every 15-minute interval between fromTime and tillTime
    while ($startTime < $endTime) {
        // Calculate the next interval of 15 minutes
        $slotTime = clone $startTime;
        $slot = $slotTime->format('H:i');

        // Calculate the potential end time for the session if it starts at this slot
        $slotEndTime = clone $slotTime;
        $slotEndTime->add(new DateInterval('PT' . $booking->sessionLength . 'M'));

        // Check if the session length fits within the available time frame
        if ($slotEndTime > $endTime) {
            break; // No further slots are valid, so break out of the loop
        }

        // Flag to determine if the slot is valid
        $isValidSlot = true;

        // Check each confirmed booking to see if it conflicts with the slot
        foreach ($confirmedBookings as $cf) {
            $cfDate = new DateTime($cf->date);

            // Only check for conflicts if the booking is on the same day
            if ($cfDate->format('Y-m-d') == $dateRef) {
                $cfStart = new DateTime($cf->startTime);
                $cfStart = $cfStart->format('H:i');
                $cfEnd = new DateTime($cf->endTime);
                $cfEnd = $cfEnd->format('H:i');

                $slotTimeRef = $slotTime->format('H:i');
                $slotEndTimeRef = $slotEndTime->format('H:i');

                // Check for any overlap between the new slot and existing bookings
                if (
                    ($slotTimeRef >= $cfStart && $slotTimeRef <= $cfEnd) ||  // Slot start time is within the confirmed booking
                    ($slotEndTimeRef >= $cfStart && $slotEndTimeRef <= $cfEnd) ||  // Slot end time is within the confirmed booking
                    ($slotTimeRef < $cfEnd && $slotEndTimeRef > $cfStart) ||  // Original condition to check overlap
                    ($slotEndTimeRef == $cfStart)  // Prevents scheduling that ends exactly when another starts
                ) {
                    $isValidSlot = false;
                    break;
                }
            }
        }

        // Check each manual booking to see if it conflicts with the slot
        foreach ($manualBookings as $mn) {
            $mnDate = new DateTime($mn->date);

            // Only check for conflicts if the booking is on the same day
            if ($mnDate->format('Y-m-d') == $dateRef) {
                $mnStart = new DateTime($mn->startTime);
                $mnStart = $mnStart->format('H:i');
                $mnEnd = new DateTime($mn->endTime);
                $mnEnd = $mnEnd->format('H:i');

                $slotTimeRef = $slotTime->format('H:i');
                $slotEndTimeRef = $slotEndTime->format('H:i');

                // Check for any overlap between the new slot and existing bookings
                if (
                    ($slotTimeRef >= $mnStart && $slotTimeRef <= $mnEnd) ||  // Slot start time is within the confirmed booking
                    ($slotEndTimeRef >= $mnStart && $slotEndTimeRef <= $mnEnd) ||  // Slot end time is within the confirmed booking
                    ($slotTimeRef < $mnEnd && $slotEndTimeRef > $mnStart) ||  // Original condition to check overlap
                    ($slotEndTimeRef == $mnStart)  // Prevents scheduling that ends exactly when another starts
                ) {
                    $isValidSlot = false;
                    break;
                }
            }
        }

        // If the slot is valid, add it to the timeSlots array
        if ($isValidSlot) {
            $timeSlots[] = $slot;
        }

        // Move to the next 15-minute interval
        $startTime->add(new DateInterval('PT15M'));
    }

    // Group time slots by day
    $day = $tf->day; // Assuming `day` is a column in your table

    if (!isset($dayTimes[$day])) {
        $dayTimes[$day] = [];
    }

    // Merge the new time slots with any existing ones for the day
    $dayTimes[$day] = array_merge($dayTimes[$day], $timeSlots);
}

foreach($availableDays as $availableDay)
{
    $dayAbr = strtolower(substr($availableDay, 0, 3));

    if ($dayAbr == $dayAbrRef)
    {
        foreach ($dayTimes as $dayTime => $slots) {
            // Check if the current day matches $daySubmit
            if ($dayAbr == $dayTime) {
                // Loop through each slot for the matched day
                foreach ($slots as $slot) {
                    // Convert the slot start time to a DateTime object
                    $slotTime = DateTime::createFromFormat('H:i', $slot);
                    $slotStart = $slotTime->format('H:i');
        
                    // Add the session length to the slot time
                    $slotEndTime = clone $slotTime; // Clone to avoid modifying the original slot time
                    $slotEndTime->add(new DateInterval('PT' . $booking->sessionLength . 'M'));
        
                    // Format the slot end time to the desired format
                    $slotEnd = $slotEndTime->format('H:i');
        
                    $sessionTimes[] = $slotStart . " - " . $slotEnd;
                }
            }
        }
    }
}

$message = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['selectDay'] == 'selectDay')
{
    $selectedDay = new DateTime ($_POST['day']);
    $date = $selectedDay->format('l, d F Y');
    $dateRef = $selectedDay->format('Y-m-d');

    if (in_array($date, $availableDates))
    {
        $daySubmit = strtolower(substr($date, 0, 3));
        $message = null;
    }
    else
    {
        $message = 'There is no availability for this day, please select another day.';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['selectSlot'] == 'selectSlot')
{
    $selectedDay = new DateTime ($_POST['day']);
    $date = $selectedDay->format('l, d F Y');
    $dateRef = $selectedDay->format('Y-m-d');

    $daySubmit = strtolower(substr($date, 0, 3));
    $slotSubmit = $_POST['slot'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['changeSlot'] == 'changeSlot')
{
    $daySubmit = null;
    $slotSubmit = null;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['confirmBooking'] == 'confirmBooking')
{
    $date = new DateTime ($_POST['date']);
    $date = $date->format('Y-m-d');
    $slot = $_POST['slot'];

    // Convert the slot start time to a DateTime object
    $slotTime = new DateTime($slot);

    // Add the session length to the slot time
    $slotEndTime = clone $slotTime; // Clone to avoid modifying the original slot time
    $slotEndTime->add(new DateInterval('PT' . $details->sessionLength . 'M'));

    // Format the slot end time to the desired format
    $slotEnd = $slotEndTime->format('H:i');

    $inserted = $scdb->insert('confirmed_bookings',
    [
        'userID' => $userID,
        'learnerID' => $lid,
        'bid' => $bid,
        'date' => $date,
        'startTime' => $slot,
        'endTime' => $slotEnd
    ]);

    $updated = $scdb->query("UPDATE bookings SET status = 4 WHERE ID = '" . $bid . "';");

    $now = date('Y-m-d');
    $updated = $scdb->query("UPDATE leads SET status = 68, statusUpdate = '" . $now . "' WHERE ID = '" . $lid . "';");

    header('Location: thank-you.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['confirmManualBooking'] == 'confirmManualBooking')
{
    $lid = isset($_POST['lid']) ? $_POST['lid'] : 0;
    $bid = isset($_POST['bid']) ? $_POST['bid'] : 0;
    $date = isset($_POST['date']) ? $_POST['date'] : null;
    $startTime = isset($_POST['startTime']) ? $_POST['startTime'] : null;
    $endTime = isset($_POST['endTime']) ? $_POST['endTime'] : null;

    $date = new DateTime ($date);
    $date = $date->format('Y-m-d');
    $startTime = new DateTime ($startTime);
    $startTime = $startTime->format('H:i');
    $endTime = new DateTime ($endTime);
    $endTime = $endTime->format('H:i');

    $inserted = $scdb->insert('confirmed_bookings',
    [
        'userID' => $userID,
        'learnerID' => $lid,
        'bid' => $bid,
        'date' => $date,
        'startTime' => $startTime,
        'endTime' => $endTime
    ]);

    $updated = $scdb->query("UPDATE bookings SET status = 4 WHERE ID = '" . $bid . "';");

    $now = date('Y-m-d');
    $updated = $scdb->query("UPDATE leads SET status = 68, statusUpdate = '" . $now . "' WHERE ID = '" . $lid . "';");

    header('Location: thank-you.php');
}

?>
<!DOCTYPE html>
<html lang="en">
<?php 
    get_eoi_header_top();
    get_header_end(); 
?>
<body>
<div id="eoi_nav" style="background-color: <?php echo topbar_colour(); ?>">
    <div class="eoi-container-large">
        <div id="eoi-nav-wrapper">
			<div id="nav-logo" class="text-center text-md-left">
				<a href="#eoi-hero">
					<img src="../assets/images/<?php echo img_prefix();?>-logo.png" style="max-width:140px;" alt="homepage">
				</a>
			</div>
            
            <div id="nav-nav">   
                &nbsp;
            </div>
        </div>
    </div>
</div>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="../assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="../assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->

<?php
    if ($type != 'manual')
    {
?>
        <div class="row mt-5">
            <div class="col-12 col-md-6 offset-md-3">
                <div class="card mt-5">
                    <div class="card-body">
                        <div class="esign_section_title">
                            <h4 class="card-title mb-0">View Booking</h4>
                        </div>
                        <p class="mt-4">Please find below the booking details, please review this information and book a slot which works for you.</p>
                        <p>When confirming a time slot, please ensure that you will be available for longer than the expected session length in case the booking runs over.</p>
                        <br>
                        <p><strong>Booking Agent:</strong> <?php echo $agent; ?></p>
                        <p><strong>Expected Session Length:</strong> <?php echo $duration; ?></p>
                        <p><strong>Booking Agent Comments:</strong> <?php echo $details->comments; ?></p>
                        <br>
                        <p>Below is a list of all days <?php echo $agent; ?> are available for this booking and the time frames for these days. Please select the day and time you would like to attend this booking below, if you <strong>cannot</strong> make any of the available slots, please press the <strong>"Reschedule"</strong> button to reschedule this booking for a later time.</p>
                        <br>
                        <table class="table display table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Available Time Frames</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    foreach ($availableDays as $day) {
                                        $dayAbr = strtolower(substr($day, 0, 3));
                                ?>
                                        <tr>
                                            <td><?php echo $day; ?></td>
                                            <td>
                                <?php
                                                foreach ($timeFrames as $tf) {
                                                    if ($tf->day === $dayAbr) {
                                                        $from = new DateTime ($tf->fromTime);
                                                        $from = $from->format('H:i');
                                                        $till = new DateTime ($tf->tillTime);
                                                        $till = $till->format('H:i');

                                                        echo $from . " - " . $till . "<br>";
                                                    }
                                                }
                                ?>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                ?>
                            </tbody>
                        </table>
                        <form method="POST">
                            <div class="form-group <?php echo $daySubmit != null ? 'hidden' : null; ?>">
                                <?php
                                    if ($message != null)
                                    {
                                ?>
                                        <div class="fail_bg">
                                            <?php
                                                echo $message;
                                            ?>
                                        </div>
                                <?php
                                    }
                                ?>
                                <div class="col-sm-6">
                                    <input type="date" name="day" id="day" class="form-control"></input>
                                </div>
                                <div class="col-sm-6 mt-2">
                                    <button type="submit" name="selectDay" value="selectDay" class="btn btn-md btn-success">Select Day</button>
                                </div>
                            </div>
                            <div class="form-group <?php echo $daySubmit != null ? null : 'hidden'; ?>">
                                <p class="mb-0">Chosen Day:</p>
                                <p>
                                    <strong>
                                        <?php
                                            echo $date;
                                        ?>
                                    </strong>
                                </p>
                            </div>
                        </form>
                        <form method="POST">
                            <div class="form-group <?php echo $daySubmit != null && $slotSubmit == null ? null : 'hidden'; ?> mt-2">
                                <div class="hidden">
                                    <input type="text" name="day" value="<?php echo $dateRef; ?>"></input>
                                </div>
                                <div class="col-sm-6">
                                    <select name="slot" id="slot" class="form-control">
                                        <option value="">-- Please Select --</option>
                                        <?php
                                            $dayTimeFrames = $scdb->get_var("SELECT count(ID) FROM tutor_availability_times WHERE day = '" . $daySubmit . "';");
                                            $i = 0;
                                            foreach($availableDays as $day)
                                            {
                                                $nextDates[$day] = getNextDayDate($day);
                                                $dayAbr = strtolower(substr($day, 0, 3));

                                                if ($dayAbr == $daySubmit)
                                                {
                                                    foreach ($dayTimes as $day => $slots) {
                                                        // Check if the current day matches $daySubmit
                                                        if ($dayAbr == $day) {
                                                            // Loop through each slot for the matched day
                                                            foreach ($slots as $slot) {
                                                                // Convert the slot start time to a DateTime object
                                                                $slotTime = DateTime::createFromFormat('H:i', $slot);
                                                    
                                                                // Add the session length to the slot time
                                                                $slotEndTime = clone $slotTime; // Clone to avoid modifying the original slot time
                                                                $slotEndTime->add(new DateInterval('PT' . $details->sessionLength . 'M'));
                                                    
                                                                // Format the slot end time to the desired format
                                                                $slotEnd = $slotEndTime->format('H:i');
                                                    
                                                                // Output the slot start and end times as an option in the dropdown
                                        ?>
                                                                <option value="<?php echo $slot; ?>"><?php echo $slot . " - " . $slotEnd; ?></option>
                                        <?php
                                                            }
                                                        }
                                                    }
                                                }
                                                $i++;
                                            }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-sm-6 mt-2">
                                    <button type="submit" name="selectSlot" value="selectSlot" class="btn btn-md btn-success">Select Time Slot</button>
                                </div>
                            </div>
                            <div class="form-group <?php echo $slotSubmit != null ? null : 'hidden'; ?>">
                                <p class="mb-0">Chosen Slot:</p>
                                <p>
                                    <strong>
                                        <?php
                                            foreach($availableDays as $day)
                                            {
                                                $nextDates[$day] = getNextDayDate($day);
                                                $dayAbr = strtolower(substr($day, 0, 3));

                                                if ($dayAbr == $daySubmit)
                                                {
                                                    foreach($dayTimes[$dayAbr] as $slot)
                                                    {
                                                        if ($slot == $slotSubmit)
                                                        {
                                                            // Convert the slot start time to a DateTime object
                                                            $slotTime = new DateTime($slot);
                                                    
                                                            // Add the session length to the slot time
                                                            $slotEndTime = clone $slotTime; // Clone to avoid modifying the original slot time
                                                            $slotEndTime->add(new DateInterval('PT' . $details->sessionLength . 'M'));
                                                    
                                                            // Format the slot end time to the desired format
                                                            $slotEnd = $slotEndTime->format('H:i');
                                                    
                                                            // Output the slot start and end times
                                                            echo $slot . " - " . $slotEnd;
                                                        }
                                                    }
                                                }
                                            }
                                        ?>
                                    </strong>
                                </p>
                            </div>
                        </form>
                        <div class="form-group row mt-2 mb-0">
                            <form method="POST">
                                <div class="hidden">
                                    <input type="date" name="date" value="<?php echo $dateRef; ?>">
                                    <input type="text" name="slot" value="<?php echo $slotSubmit; ?>">
                                </div>
                                <div class="row ml-2">
                                    <div class="<?php echo $slotSubmit != null ? null : 'hidden'; ?>">
                                        <button type="submit" name="changeSlot" value="changeSlot" class="btn btn-md btn-info ml-2">Change Slot</button>
                                        <button type="submit" name="confirmBooking" id="confirmBooking" value="confirmBooking" class="btn btn-md btn-success ml-2">Confirm Booking</button>
                                    </div>
                                    <button type="button" id="reschedule" class="btn btn-md btn-danger ml-2 reschedule">Reschedule</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
    else
    {
        $manual = $scdb->get_row("SELECT * FROM manual_bookings WHERE bid = '" . $bid . "';");

        $manualDate = new DateTime ($manual->date);
        $manualDate = $manualDate->format('l, d F Y');

        $manualStart = new DateTime ($manual->startTime);
        $manualStartTime = $manualStart->format('H:i');
        $manualEndTime = clone($manualStart);
        $manualEndTime->add(new DateInterval('PT' . $details->sessionLength . 'M'));
        $manualEndTime = $manualEndTime->format('H:i');
?>
        <div class="row mt-5">
            <div class="col-12 col-md-6 offset-md-3">
                <div class="card mt-5">
                    <div class="card-body">
                        <div class="esign_section_title">
                            <h4 class="card-title mb-0">View Booking</h4>
                        </div>
                        <p class="mt-4">Please find below the booking details, please review this information and confirm the booking.</p>
                        <p>When confirming, please ensure that you will be available for longer than the expected session length in case the booking runs over.</p>
                        <br>
                        <p><strong>Booking Agent:</strong> <?php echo $agent; ?></p>
                        <p><strong>Booking Date:</strong> <?php echo $manualDate; ?></p>
                        <p><strong>Session Start Time:</strong> <?php echo $manualStartTime; ?></p>
                        <p><strong>Expected Session Length:</strong> <?php echo $duration; ?></p>
                        <p><strong>Expected End Time:</strong> <?php echo $manualEndTime; ?></p>
                        <p><strong>Booking Agent Comments:</strong> <?php echo $details->comments; ?></p>
                        <br>
                        <p>If you <strong>cannot</strong> make this booking, please contact the Booking Agent to discuss alternatives.</p>
                        <br>
                        <div class="form-group row mt-2 mb-0">
                            <form method="POST">
                                <input type="hidden" name="lid" value="<?php echo $details->learnerID; ?>">
                                <input type="hidden" name="bid" value="<?php echo $details->ID; ?>">
                                <input type="hidden" name="date" value="<?php echo $manualDate; ?>">
                                <input type="hidden" name="startTime" value="<?php echo $manualStartTime; ?>">
                                <input type="hidden" name="endTime" value="<?php echo $manualEndTime; ?>">
                                <div class="row ml-2">
                                    <button type="submit" name="confirmManualBooking" id="confirmManualBooking" value="confirmManualBooking" class="btn btn-md btn-success ml-2">Confirm Booking</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
?>
<!-- ============================================================== -->
<!-- End Wrapper -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<!-- Bootstrap popper Core JavaScript -->
<script src="../assets/node_modules/popper/popper.min.js"></script>
<script src="../assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="../dist/js/perfect-scrollbar.jquery.min.js"></script>
<!--Wave Effects -->
<script src="../dist/js/waves.js"></script>
<!--Menu sidebar -->
<script src="../dist/js/sidebarmenu.js"></script>
<!--Custom JavaScript -->
<script src="../dist/js/custom.min.js"></script>
<script src="../dist/js/pca.js"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->

<!-- Reschedule Modal -->
<div class="modal fade" id="rescheduleModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Reschedule Booking</h4>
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
    $('.reschedule').on('click', function() {
        $('.modal-body2').load('reschedule-booking.php', function() {
            $('#rescheduleModal').modal({
                show: true
            });
        });
    });
</script>