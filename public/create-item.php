<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$table = $_POST['table'];
$nameColumn = isset($_POST['nameColumn']) ? $_POST['nameColumn'] : "name";
$name = isset($_POST['name']) ? $_POST['name'] : "New";

if (isset($table) && isset($nameColumn) && isset($name))
{
    $inserted = $scdb->insert($table,
    [
        $nameColumn => $name
    ]);
    
    return $scdb->getInsert_Id();
}

return false;