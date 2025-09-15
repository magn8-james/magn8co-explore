<?php
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];

    if (!empty($id) && !empty($title)) {
        $scdb->query("UPDATE content_blocks SET
        title = '".$title."' WHERE ID = '".$id."';");
        echo 'success';
    } else {
        echo 'error';
    }
}
?>
