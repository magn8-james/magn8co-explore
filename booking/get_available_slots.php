<?php
include 'validate.php';

function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/availability.log';

    //open the file for appending. If it doesn't exist, it will be created.
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        //loop through each variable and write to the log file
        foreach ($values as $value) {
            //convert the variable to a readable string (for arrays/objects)
            $output = print_r($value, true);
            //write the output to the file, followed by a newline for separation
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }

        //close the file after writing
        fclose($fileHandle);
    } else {
        //if the file can't be opened, log an error to the default error log
        error_log("Failed to open lukeTesting.log for writing.");
    }
}

// Get the selected date from the AJAX request
$selectedDate = $_POST['selected_date'];

// Check if the date is provided
if (!$selectedDate) {
    echo "<option value=''>No Availability</option>";
    exit;
}

// Format the date as required
$daySubmit = date('l', strtotime($selectedDate)); // Get the day of the week from the selected date
$daySubmit = strtolower(substr($daySubmit, 0, 3));

// Fetch the available slots from the database for the selected date
$timeFrames = $scdb->get_results("SELECT * FROM tutor_availability_times WHERE day = '" . $daySubmit . "' AND userID = '" . $details->userID . "';");

$today = date('Y-m-d');
$confirmedBookings = $scdb->get_results("SELECT * FROM confirmed_bookings WHERE userID = '" . $userID . "' AND date > '" . $today . "';");
$manualBookings = $scdb->get_results("SELECT * FROM manual_bookings WHERE userID = '" . $userID . "' AND date > '" . $today . "';");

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
        $slotEndTime->add(new DateInterval('PT' . $details->sessionLength . 'M'));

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

logToLukesLog('2', $dayTimes);

if ($dayTimes) {
    // If slots are available, display them
    foreach ($dayTimes as $dayTime) {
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
    
                echo "<option value='" . $slotStart . "'>" . $slotStart . " - " . $slotEnd . "</option>";
            }
        }
    }
} else {
    // If no slots are available, display "No Availability"
    echo "<option value=''>No Availability</option>";
}
?>