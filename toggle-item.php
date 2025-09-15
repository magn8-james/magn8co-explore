<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$table = isset($_GET['table']) ? $_GET['table'] : (isset($_POST['table']) ? $_POST['table'] : null);
$itemID = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : null);
$column = isset($_GET['column']) ? $_GET['column'] : (isset($_POST['column']) ? $_POST['column'] : "active");

if (isset($table) && isset($itemID)) {
    switch ($table) {
        case "admin_users":
            $active = $scdb->get_var("SELECT " . $column . " FROM " . $table . " WHERE userID = " . $itemID . ";");
            break;

        default:
            $active = $scdb->get_var("SELECT " . $column . " FROM " . $table . " WHERE ID = " . $itemID . ";");
            break;
    }

    $new = $active == 1 ? 0 : 1;

    switch ($table) {
        case "admin_users":
            $scdb->query("UPDATE " . $table . " SET " . $column . " = " . $new . " WHERE userID = " . $itemID . ";");
            break;

        default:
            $scdb->query("UPDATE " . $table . " SET " . $column . " = " . $new . " WHERE ID = " . $itemID . ";");
            break;
    }

    $origin = isset($_GET['origin']) ? $_GET['origin'] : (isset($_POST['origin']) ? $_POST['origin'] : 'dashboard');
    header("Location: " . $origin . ".php");
    exit;
}

return true;
