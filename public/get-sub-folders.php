<?php
include 'load.php';
error_reporting(E_ALL);

$directory = isset($_POST['directory']) ? $_POST['directory'] : "/";

$ftpURI = "launch.magn8test.co.uk";
$ftp = ftp_connect($ftpURI) or die("Couldn't connect to $ftpURI");
$pass = "#]}1KYM;z*@{";
$username = "launch@magn8test.co.uk";

ftp_login($ftp, $username, $pass) or die("Couldn't login to " . $ftpURI);
ftp_pasv($ftp, true);

$ftpResponse = ftp_mlsd($ftp, $directory);

function countSubFolders ($directory)
{
    global $ftp;
    $allFolders = ftp_mlsd($ftp, $directory);

    foreach ($allFolders as $item)
    {
        if ($item["type"] == "dir")
        {
            return true;
        }
    }
    return false;
}

$folders = [];

foreach ($ftpResponse as $item)
{
    if ($item["type"] == "dir")
    {
        $subFolders = countSubFolders($directory . "/" . $item["name"]);
        $dropdown = $subFolders ? "<i class='fas fa-caret-right w-10p pr-2 folderDropdown'></i>" : "<i class='far fa-caret-right w-10p pr-2' style='color: #17171f;'></i>";
        $folder = (object)
        [
            "name" => $item["name"],
            "path" => $directory . "/" . $item["name"],
            "dropdown" => $dropdown
        ];

        $folders[] = $folder;
    }
}

usort($folders, fn($a, $b) => strcmp(strtolower($a->name), strtolower($b->name)));

ftp_close($ftp);

$response = (object)
[
    "folders" => $folders
];

echo json_encode($response);