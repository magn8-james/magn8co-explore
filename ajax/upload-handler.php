<?php
include '../load.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

if (isset($_FILES['attachment']) && isset($_POST['folder']))
{
    $result = uploadFile($_FILES['attachment'], $_POST['folder']);

    if ($result)
    {
        echo json_encode(
            [
                'success' => true,
                'filename' => $result
            ]
        );
    }
    else
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'Upload failed.'
            ]
        );
    }
}
else
{
    if (isset($_FILES['attachment']) && !isset($_POST['folder']))
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'No folder specified.'
            ]
        );
    }
    else if (!isset($_FILES['attachment']) && isset($_POST['folder']))
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'No file uploaded.'
            ]
        );
    }
    else
    {
        echo json_encode(
            [
                'success' => false,
                'error' => 'No file uploaded or folder specified.'
            ]
        );
    }
}
?>