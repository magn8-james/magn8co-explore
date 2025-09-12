<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //get the JSON-encoded data from the request body
    $input = file_get_contents("php://input");
    //decode json to retrieve data array
    $data = json_decode($input, true)['data'];

    //set http headers for the response
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="exported_data.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    //open a file
    $output = fopen('php://output', 'w');
    //iterate over each row of data and write it to csv file
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    //close the file handle
    fclose($output);
    exit;
}
