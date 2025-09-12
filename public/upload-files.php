<?php
include 'load.php';
error_reporting(E_ALL);

$localDirectory = isset($_POST['localirectory']) ? $_POST['localirectory'] : "/";
$serverDirectory = isset($_POST['serverDirectory']) ? $_POST['serverDirectory'] : "/";

$ftpURI = "launch.magn8test.co.uk";
$pass = "#]}1KYM;z*@{";
$username = "launch@magn8test.co.uk";

if (isset($_FILES['files'])) 
{
    $ftp = ftp_connect($ftpURI) or die("Couldn't connect to $ftpURI");
    ftp_login($ftp, $username, $pass) or die("Couldn't login to " . $ftpURI);
    ftp_pasv($ftp, true);

    ftp_chdir($ftp, $serverDirectory);

    foreach ($_FILES['files']['tmp_name'] as $index => $tmpFilePath) 
    {
        $fileName = $_FILES['files']['name'][$index];

        $upload = ftp_put($ftp, $fileName, $tmpFilePath, FTP_BINARY);

        if (!$upload) 
        {
            var_dump("Failed to upload file: $fileName\n");
        }
    }
} 
else 
{
    http_response_code(400);
    echo "No files uploaded.";
}

ftp_close($ftp);

$response = (object)
[
    "files" => $files
];

echo json_encode($fileName);