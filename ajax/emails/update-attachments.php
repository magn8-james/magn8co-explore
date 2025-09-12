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

    $explodedFirstAttachment = explode('/', $attachmentsArray[0]);
    $firstAttachment = end($explodedFirstAttachment);
    $attachmentCheck = substr($firstAttachment, 17);

    if ($attachmentCheck != '')
    {
        $newAttachments = $existingAttachments . ',' . $fileName;
    }
    else
    {
        $newAttachments = $fileName;
    }

    if (isset($newAttachments))
    {
        $updated = $scdb->query("UPDATE emails SET attachment = '" . $newAttachments . "' WHERE ID = '" . $emailID . "';");

        $explodedAttachmentName = explode('/', $fileName);
        $attachmentName = end($explodedAttachmentName);
        $displayName = substr($attachmentName, 17);

        echo json_encode(
            [
                'success' => true,
                'message' => 'Attachment updated successfully.',
                'fileName' => $fileName,
                'displayName' => $displayName
            ]
        );
    }
    else
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'Failed to upload attachment.'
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