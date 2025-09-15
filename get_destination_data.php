<?php

include "load.php";
if (isset($_GET['destinationID'])) {
    $destinationID = $_GET['destinationID'];
    $destinationData = $scdb->get_row("SELECT * FROM destination WHERE ID = " . $destinationID);

    echo json_encode($destinationData);
    exit;
}
