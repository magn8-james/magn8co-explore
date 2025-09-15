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

ftp_chdir($ftp, $directory);
$ftpResponse = ftp_mlsd($ftp, $directory);

$files = [];

foreach ($ftpResponse as $item)
{
    if ($item["type"] == "cdir" || $item["type"] == "pdir" || $item["type"] == "dir") continue;
    
    if ($item["size"] > 1073741824)
    {
        $size = number_format($item["size"] / 1073741824, 2, ".", ",") . " GB";
    }
    else if ($item["size"] > 1048576)
    {
        $size = number_format($item["size"] / 1048576, 2, ".", ",") . " MB";
    }
    else if ($item["size"] > 1024)
    {
        $size = number_format($item["size"] / 1024, 2, ".", ",") . " KB";
    }
    else
    {
        $size = number_format($item["size"], 0, ".", ",") . " B";
    }

    $file = (object)
    [
        "name" => $item["name"],
        "modified" => date("jS M H:i", ftp_mdtm($ftp, $item["name"])),
        "size" => $size
    ];

    $files[] = $file;
}

usort($files, fn($a, $b) => strcmp(strtolower($a->name), strtolower($b->name)));

ftp_close($ftp);

$response = (object)
[
    "files" => $files
];

echo json_encode($response);