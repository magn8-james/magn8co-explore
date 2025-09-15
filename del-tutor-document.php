<?php
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$tutorID = isset($_GET['tutorID']) ? $_GET['tutorID'] : 0;
$deleted = $scdb->query("DELETE FROM tutor_documents WHERE ID = '" . $id . "'");
header('Location: tutor-documents.php?id=' . $tutorID);
end;
?>