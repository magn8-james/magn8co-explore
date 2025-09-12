<?php
include 'load.php';

header('Content-Type: application/json');

if (isset($_GET['searchTerm'])) {
    $searchTerm = strtoupper($_GET['searchTerm']);

    $searchTermEscaped = $lardb->escape($searchTerm);

    $query = "SELECT DISTINCT postcode FROM aeb_postcodes WHERE postcode LIKE '" . $searchTermEscaped . "%' ORDER BY postcode ASC LIMIT 50";

    $results = $lardb->get_results($query);

    $data = array();

    $data[] = array(
        'id' => $searchTermEscaped . '*',
        'text' => 'All postcodes starting with "' . $searchTermEscaped . '"'
    );

    $data[] = array(
        'id' => $searchTermEscaped . '*NUM',
        'text' => 'All postcodes starting with "' . $searchTermEscaped . '" followed by a number'
    );
    $data[] = array(
        'id' => 'no_postcode',
        'text' => 'No Postcode'
    );

    if ($results) {
        foreach ($results as $row) {
            $data[] = array(
                'id' => $row->postcode,
                'text' => $row->postcode
            );
        }
    } else {
    }

    echo json_encode($data);
    exit;
}

echo json_encode([]);
?>