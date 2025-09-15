<?php
include 'load.php';
error_reporting(E_ALL);

$localDirectory = isset($_POST['localirectory']) ? $_POST['localirectory'] : "/";
$serverDirectory = isset($_POST['serverDirectory']) ? $_POST['serverDirectory'] : "/";

$ftpURI = "launch.magn8test.co.uk";
$pass = "#]}1KYM;z*@{";
$username = "launch@magn8test.co.uk";

if (isset($_POST['files'])) 
{
    $ftp = ftp_connect($ftpURI) or die("Couldn't connect to $ftpURI");
    ftp_login($ftp, $username, $pass) or die("Couldn't login to " . $ftpURI);
    ftp_pasv($ftp, true);

    ftp_chdir($ftp, $serverDirectory);

    foreach ($_POST['files'] as $index => $filePath) 
    {
        $upload = ftp_get($ftp, $local_file, $filePath, FTP_BINARY);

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