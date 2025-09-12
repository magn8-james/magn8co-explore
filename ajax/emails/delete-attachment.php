<?php
include '../../load.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

$emailID = isset($_POST['id']) ? addslashes($_POST['id']) : 0;
$fileName = isset($_POST['filename']) ? addslashes($_POST['filename']) : '';

if ($emailID > 0 && $fileName != '')
{
    $existingAttachments = $scdb->get_var("SELECT attachment FROM emails WHERE ID = '" . $emailID . "';");
    
    $attachmentsArray = explode(',', $existingAttachments);

    $index = array_search($fileName, $attachmentsArray);

    if ($index !== false)
    {
        unset($attachmentsArray[$index]);
        $attachmentsArray = array_values($attachmentsArray);
        $newAttachments = implode(',', $attachmentsArray);

        $deleted = $scdb->query("UPDATE emails SET attachment = '" . $newAttachments . "' WHERE ID = '" . $emailID . "';");

        echo json_encode(
            [
                'success' => true,
                'message' => 'Attachment deleted successfully.'
            ]
        );
    }
    else
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'Failed to delete attachment.'
            ]
        );
    }
}
else
{
    if ($emailID <= 0 && $fileName == '')
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'No email ID or file name specified.'
            ]
        );
    }
    else if ($emailID <= 0 && $fileName != '')
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'No email ID specified.'
            ]
        );
    }
    else
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'No file name specified.'
            ]
        );
    }
}