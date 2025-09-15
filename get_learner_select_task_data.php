<?php
include 'load.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$query = isset($_POST['query']) ? $_POST['query'] : ''; // Get the query parameter

// Fetch learner data based on the search query
$baseQuery = "
    SELECT
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName` 
    FROM leads AS l
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    WHERE (
        l.firstName LIKE '%" . $query . "%'
        OR l.lastName LIKE '%" . $query . "%'
        OR CONCAT(l.firstName, ' ', l.lastName) LIKE '%" . $query . "%'
        OR l.emailAddress LIKE '%" . $query . "%'
        OR l.tel LIKE '%" . $query . "%'
        OR ocd.niNumber LIKE '%" . $query . "%'
        OR ocd.ulNumber LIKE '%" . $query . "%'
        OR ocd.lrNumber LIKE '%" . $query . "%'
    )
    GROUP BY l.ID
";

$results = $scdb->get_results($baseQuery);

// Prepare the response
$learners = [];
foreach ($results as $result) {
    $learners[] = [
        'ID' => $result->ID,
        'Name' => stripslashes($result->fullName)
    ];
}

// var_dump($query, $baseQuery, $learners);

// Return JSON response
header('Content-Type: application/json');
echo json_encode($learners);