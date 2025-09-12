<?php
include 'load.php';

header('Content-Type: application/json');

if (isset($_GET['searchTerm'])) {
    $searchTerm = strtoupper($_GET['searchTerm']);

    $searchTermEscaped = $lardb->escape($searchTerm);

    $query = "SELECT DISTINCT postcode FROM aeb_postcodes WHERE postcode LIKE '" . $searchTermEscaped . "%' ORDER BY postcode ASC LIMIT 50";

    $results = $lardb->get_results($query);

    $data = array();

    if ($results) {

        $data[] = array(
            'id' => $searchTermEscaped . '*',
            'text' => 'All postcodes starting with "' . $searchTermEscaped . '"'
        );

        foreach ($results as $row) {
            $data[] = array(
                'id' => $row->postcode,
                'text' => $row->postcode
            );
        }
    } else {
        $data[] = array(
            'id' => $searchTermEscaped . '*',
            'text' => 'All postcodes starting with "' . $searchTermEscaped . '"'
        );
    }

    echo json_encode($data);
    exit;
}

echo json_encode([]);
?>