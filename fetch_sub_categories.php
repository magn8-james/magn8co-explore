<?php
include 'load.php';

if (isset($_POST['sofID'])) {
    $sofID = $_POST['sofID'];
    $query = "SELECT f.ID, f.status FROM funding_categories fc 
              JOIN funder_categories f ON fc.catID = f.ID 
              WHERE fc.fid = '" . $sofID . "' AND f.active = 1";
    $result = $scdb->get_results($query, ARRAY_A);

    if ($result) {
        echo '<option value="">--- please select ---</option>';
        foreach ($result as $row) {
            echo '<option value="' . $row['ID'] . '">' . $row['status'] . '</option>';
        }
    } else {
        echo '<option value="">No sub-categories available</option>';
    }
}
