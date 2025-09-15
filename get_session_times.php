<?php
    include ('load.php');
    include ('load_api.php');

    $chosenDate = isset($_GET['day']) ? $_GET['day'] : '';
    $msid = isset($_GET['msid']) ? $_GET['msid'] : null;

    $date = new DateTime ($chosenDate);
    $dateRef = $date->format('Y-m-d');
    $longDate = $date->format('l, d F Y');
    $dayAbrRef = strtolower(substr($longDate, 0, 3));

    $booking = $scdb->get_row("SELECT * FROM bookings WHERE scheduleID = '" . $msid . "';");
    $userID = $booking->userID;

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

    echo json_encode($sessionTimes);
?>