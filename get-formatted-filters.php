<?php
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filters = $_POST['filters'];
    $formattedFilters = array();

    // Format Status
    if ($filters['Status'] !== 'All') {
        if (strpos($filters['Status'], 'learner_') !== false) {
            $statusId = str_replace('learner_', '', $filters['Status']);
            $status = $scdb->get_row("SELECT status FROM status WHERE ID = '$statusId'");
            if ($status) {
                $formattedFilters[] = array('key' => 'Status', 'value' => $status->status);
            }
        } else if (strpos($filters['Status'], 'course_') !== false) {
            $statusId = str_replace('course_', '', $filters['Status']);
            $status = $scdb->get_row("SELECT status FROM learner_course_statuses WHERE ID = '$statusId'");
            if ($status) {
                $formattedFilters[] = array('key' => 'Course Status', 'value' => $status->status);
            }
        }
    }

    // Format Course Type
    if ($filters['CourseType'] !== 'All') {
        if ($filters['CourseType'] === 'Not Provided') {
            $formattedFilters[] = array('key' => 'Course Type', 'value' => 'Not Provided');
        } else {
            $courseType = $scdb->get_row("SELECT name FROM course_interests WHERE ID = '{$filters['CourseType']}'");
            if ($courseType) {
                $formattedFilters[] = array('key' => 'Course Type', 'value' => $courseType->name);
            }
        }
    }

    // Format Gender
    if ($filters['Gender'] !== 'All') {
        $genderMap = array('M' => 'Male', 'F' => 'Female');
        if (isset($genderMap[$filters['Gender']])) {
            $formattedFilters[] = array('key' => 'Gender', 'value' => $genderMap[$filters['Gender']]);
        }
    }

    // Format Ethnicity
    if ($filters['Ethnicity'] !== 'All') {
        $ethnicity = $scdb->get_row("SELECT fe_display FROM ilr_ethnicity WHERE code = '{$filters['Ethnicity']}'");
        if ($ethnicity) {
            $formattedFilters[] = array('key' => 'Ethnicity', 'value' => $ethnicity->fe_display);
        }
    }

    // Format Employment
    if ($filters['Employment'] !== 'All') {
        $employment = $scdb->get_row("SELECT be_display FROM ilr_OutType WHERE code = '{$filters['Employment']}'");
        if ($employment) {
            $formattedFilters[] = array('key' => 'Employment', 'value' => $employment->be_display);
        }
    }

    // Format Disability
    if ($filters['Disability'] !== 'All') {
        $disability = $scdb->get_row("SELECT fe_display FROM ilr_LDDCat WHERE code = '{$filters['Disability']}'");
        if ($disability) {
            $formattedFilters[] = array('key' => 'Disability', 'value' => $disability->fe_display);
        }
    }

    // Format DOB
    if ($filters['DOB'] !== 'All' && !empty($filters['DOBDate'])) {
        $formattedFilters[] = array(
            'key' => 'Date of Birth',
            'value' => $filters['DOB'] . ' ' . date('d/m/Y', strtotime($filters['DOBDate']))
        );
    }

    // Format Area
    if ($filters['Area'] !== 'All') {
        $formattedFilters[] = array('key' => 'Area', 'value' => $filters['Area']);
    }

    // Format Course filter (multi-select)
    if (isset($filters['Course'])) {
        // Handle JSON string format
        if (is_string($filters['Course']) && substr($filters['Course'], 0, 1) === '[') {
            $filters['Course'] = json_decode($filters['Course'], true);
        }

        // Process course IDs if they exist and aren't empty or "All"
        if (is_array($filters['Course']) && !empty($filters['Course']) && !in_array('All', $filters['Course'])) {

            // Split into regular and PICS courses
            $regularCourses = [];
            $picsCourses = [];

            foreach ($filters['Course'] as $courseFilter) {
                if (strpos($courseFilter, 'course_') === 0) {
                    $regularCourseId = str_replace('course_', '', $courseFilter);
                    $regularCourses[] = $regularCourseId;
                } elseif (strpos($courseFilter, 'pics_') === 0) {
                    $picsCourseTitle = str_replace('pics_', '', $courseFilter);
                    $picsCourses[] = $picsCourseTitle;
                }
            }

            // Format regular courses
            if (!empty($regularCourses)) {
                $courseIdsStr = implode("','", $regularCourses);
                $query = "SELECT courseName FROM courses WHERE ID IN ('{$courseIdsStr}')";
                $courseNames = $scdb->get_col($query);

                if (!empty($courseNames)) {
                    $formattedFilters[] = array(
                        'key' => 'Current Courses',
                        'value' => implode(', ', $courseNames)
                    );
                }
            }

            // Format PICS courses
            if (!empty($picsCourses)) {
                $formattedFilters[] = array(
                    'key' => 'PICS Historical Courses',
                    'value' => implode(', ', $picsCourses)
                );
            }
        }
    }

    echo json_encode(array('success' => true, 'filters' => $formattedFilters));
} else {
    echo json_encode(array('success' => false, 'message' => 'Invalid request method'));
}
