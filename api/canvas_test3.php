<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

include('../canvasAPI/src/LonghornOpen/CanvasApi/CanvasApiClient.php');
    
    $api_host = 'netcomtraining.instructure.com';
    $access_key = 'f6HUJRM2KxVQaPAxvDMQTrKrhPKkUkvURx6hV2nEzAG4AyhvrZtVcNmBDZGn9ukW';
    $api = new CanvasApiClient($api_host, $access_key);
    
    // Some API calls return a single object, which will be given as a stdClass.
    $me = $api->get('/users/self');
    echo($me->name);
    
    // Some API calls return lists, which will be given as PHP7 Iterators.
    // If there are multiple pages of results, the iterator will automatically fetch them.
//    $my_courses = $api->get('/courses?per_page=100');
//    foreach ($my_courses as $my_course) {
//        echo($my_course->name);
//    }

    // Some API calls (e.g. Enrollment Terms) return lists which are wrapped in a wrapper element, which you can provide:
   // $terms = $api->get('/accounts/1/terms', 'enrollment_terms');
?>