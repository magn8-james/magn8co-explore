<?php
include 'load.php';

$linkID = isset($_GET['id']) ? $_GET['id'] : 0;
$courseID = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

$updated = $scdb->query("DELETE FROM eps_course_links WHERE ID = '" . $linkID . "';");

header("Location: edit-eps-course-links.php?ccid=" . $courseID); 