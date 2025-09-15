<?php
include 'load.php';

$ftpURI = "launch.magn8test.co.uk";

$ftp = ftp_connect($ftpURI) or die("Couldn't connect to $ftpURI");
$pass = "#]}1KYM;z*@{";
$username = "launch@magn8test.co.uk";

$directory = "/";

ftp_login($ftp, $username, $pass) or die("Couldn't login to " . $ftpURI);

ftp_pasv($ftp, true);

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

$ftpResponse = ftp_mlsd($ftp, $directory);
// var_dump($ftpResponse[4]);
$folders = [];
$files = [];

function getContents ($directory, $getFiles = true)
{
    global $ftp;
    $ftpResponse = ftp_mlsd($ftp, $directory);
    $folders = [];
    $files = [];

    foreach ($ftpResponse as $item)
    {
        if ($item["type"] == "cdir" || $item["type"] == "pdir") continue;

        if ($item["type"] == "dir")
        {
            $subFolders = countSubFolders($directory . "/" . $item["name"]);
            $dropdown = $subFolders ? "<i class='fas fa-caret-right w-10p pr-2 folderDropdown'></i>" : "<i class='far fa-caret-right w-10p pr-2' style='color: #17171f;'></i>";
            $folder = (object)
            [
                "name" => $item["name"],
                "path" => $directory . $item["name"],
                "dropdown" => $dropdown,
                "modified" => "No Data",
                "size" => "No Data"
            ];

            $folders[] = $folder;
        }
        else if ($getFiles)
        {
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
    }

    return [$folders, $files];
}

[$folders, $files] = getContents($directory);
usort($folders, fn($a, $b) => strcmp(strtolower($a->name), strtolower($b->name)));
usort($files, fn($a, $b) => strcmp(strtolower($a->name), strtolower($b->name)));
ftp_close($ftp);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/magn8-favicon.png">
    <title>FTP</title>

	<link href="ftp.css" rel="stylesheet">
	<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
</head>
<body>
    <div class="flex w-100" style="height: 100svh;">
        <div class="menu">
            <div class="logo"></div>
            <div class="options">
                <!-- <a href="main.php" class="option"><i class="fas fa-map fa-lg"></i></a>
                <a href="team.php" class="option"><i class="fas fa-users fa-lg"></i></a>
                <a href="industry.php" class="option"><i class="fas fa-industry fa-lg"></i></a>
                <a href="me.php" class="option"><i class="fas fa-user-tie fa-lg"></i></a> -->
            </div>
        </div>
        <div class="page">
            <div class="header"></div>
            <div class="content px-2 pt-2">
                <div class="h-100 w-100 flex justify-between gap-2">
                    <div class="col-12">
                        <div class="card">
                            <div class="cardHeader flex justify-between items-center">
                                <div class="flex items-center">
                                    <span id="serverName">Local Files</span>
                                    <span class="cardSubHeader ml-2" id="localPath">/</span>
                                </div>
                                <div class="flex gap-1 justify-end">
                                    <button type="button" class="button" id="pushFiles" title="Push Selected Files"><i class="fas fa-cloud-upload-alt"></i></button>
                                    <button type="button" class="button" id="openFolder" title="Open Folder"><i class="fas fa-folder"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <div class="col-8">
                                <div class="card mt-2">
                                    <div class="flex py-2">
                                        <div class="col-24">Folder Structure</div>
                                    </div>
                                    <hr>
                                    <div class="scroll-y" style="height: 80svh; max-height: 80svh;" id="localFolderStructure">

                                    </div>
                                </div>
                            </div>
                            <div class="col-16">
                                <div class="card mt-2">
                                    <div class="flex items-center py-2" style="padding-right: 2px;">
                                        <div class="col-12">Name</div>
                                        <div class="col-6">Last Modified</div>
                                        <div class="col-4">Size</div>
                                        <div class="col-2 flex justify-end"><input type="checkbox" class="simpleCheck mr-1" id="checkAllLocal"></div>
                                    </div>
                                    <hr>
                                    <div class="scroll-y" id="localFiles" style="height: 80svh; max-height: 80svh;">

                                    </div>
                                </div>
                            </div>
                            <script>
                                let mainDirectoryHandle;
                                let currentServerDirectory;
                                let currentLocalDirectory;
                                let folderHandles = new Map();
                                let localFiles = [];

                                function formatNumber (number, decimals, dec_point, thousands_sep) 
                                {
                                    number = number.toFixed(decimals);

                                    var nstr = number.toString();
                                    nstr += '';
                                    x = nstr.split('.');
                                    x1 = x[0];
                                    x2 = x.length > 1 ? dec_point + x[1] : '';
                                    var rgx = /(\d+)(\d{3})/;

                                    while (rgx.test(x1))
                                    {
                                        x1 = x1.replace(rgx, '$1' + thousands_sep + '$2');
                                    }

                                    return x1 + x2;
                                }

                                function formatDate(date) 
                                {
                                    const day = date.getDate();
                                    const month = date.toLocaleString('en-UK', { month: 'short' });
                                    const hours = date.getHours().toString().padStart(2, '0');
                                    const minutes = date.getMinutes().toString().padStart(2, '0');

                                    const ordinalSuffix = (n) => 
                                    {
                                        const suffixes = ['th', 'st', 'nd', 'rd'];
                                        const v = n % 100;
                                        return n + (suffixes[(v - 20) % 10] || suffixes[v] || suffixes[0]);
                                    };

                                    return `${ordinalSuffix(day)} ${month} ${hours}:${minutes}`;
                                }

                                function formatBytes(bytes) 
                                {
                                    if (bytes > 1073741824)
                                    {
                                        return formatNumber(bytes / 1073741824, 2, ".", ",") + " GB";
                                    }
                                    else if (bytes > 1048576)
                                    {
                                        return formatNumber(bytes / 1048576, 2, ".", ",") + " MB";
                                    }
                                    else if (bytes > 1024)
                                    {
                                        return formatNumber(bytes / 1024, 2, ".", ",") + " KB";
                                    }
                                    else
                                    {
                                        return formatNumber(bytes, 0, ".", ",") + " B";
                                    }
                                }

                                async function listFolders(directoryHandle, path = '') 
                                {
                                    let folders = ``;
                                    for await (const [name, handle] of directoryHandle)
                                    {
                                        const fullPath = `${path}/${name}`;

                                        if (handle.kind === 'directory') 
                                        {
                                            let subFolders = await listFolders(handle, fullPath);
                                            let dropdown = subFolders != "" ? "<i class='fas fa-caret-right w-10p pr-2 folderDropdown'></i>" : "<i class='far fa-caret-right w-10p pr-2' style='color: #17171f;'></i>";
                                            
                                            folderHandles.set(fullPath, handle);

                                            folders += `
                                                <div class="py-1 folder" data-path="${fullPath}">
                                                    <div class="col-24 ellipsis folderTitle">${dropdown}<span class="folderView">${name}</span></div>
                                                    <div class="subFolders">
                                                        ${subFolders}
                                                    </div>
                                                </div>
                                            `;
                                        }
                                    }

                                    return folders;
                                }

                                async function listFiles(directoryHandle)
                                {
                                    $("#localFiles").empty();
                                    for await (const [name, handle] of directoryHandle)
                                    {
                                        if (handle.kind === 'file') 
                                        {
                                            const file = await handle.getFile();
                                            let lastModified = formatDate(new Date(file.lastModified));
                                            let size = formatBytes(file.size);

                                            let fileID = `${directoryHandle.name}_${name}`;
                                            localFiles[fileID] = {handle, file};

                                            $("#localFiles").append(`
                                                <div class="flex items-center py-2 file" data-id="${fileID}">
                                                    <div class="col-12 ellipsis"><i class='fas fa-file-alt mr-2'></i>${file.name}</div>
                                                    <div class="col-6">${lastModified}</div>
                                                    <div class="col-4">${size}</div>
                                                    <div class="col-2 flex justify-end"><input type="checkbox" class="simpleCheck mr-1 fileCheck"></div>
                                                </div>
                                            `);
                                        }
                                    }
                                }

                                $(document).on("click", "#openFolder", async () =>
                                {
                                    mainDirectoryHandle = await window.showDirectoryPicker();
                                    let folders = await listFolders(mainDirectoryHandle);
                                    folderHandles.set("/", mainDirectoryHandle);

                                    $("#localFolderStructure").empty();
                                    $("#localFolderStructure").append(`
                                        <div class="py-1 folder" data-path="/">
                                            <div class="col-24 ellipsis folderTitle"><i class='fas fa-caret-right w-10p pr-2 folderDropdown'></i><span class="folderView viewingFolder">${mainDirectoryHandle.name}</span></div>
                                            <div class="subFolders">
                                                ${folders}
                                            </div>
                                        </div>
                                    `);
                                    
                                    await listFiles(mainDirectoryHandle);
                                });
                                
                                $("#localFolderStructure").on("click", ".folderDropdown", function ()
                                {
                                    let thisFolder = $(this).parent().parent();
                                    let subFolders = $(this).parent().next();

                                    if ($(subFolders).hasClass("openFolder"))
                                    {
                                        $(subFolders).removeClass("openFolder");
                                        $(this).addClass("fa-caret-right");
                                        $(this).removeClass("fa-caret-down");
                                    }
                                    else
                                    {
                                        let exists = $(subFolders).length > 0;

                                        if (!exists)
                                        {
                                            $(thisFolder).append(`<div class="subFolders"></div>`);
                                            subFolders = $(thisFolder).find(".subFolders");

                                            $.ajax(
                                            {
                                                type: 'POST',
                                                url: 'get-sub-folders.php',
                                                dataType: "json",
                                                data: 
                                                {
                                                    directory: $(thisFolder).data("path")
                                                },
                                                success: function(response) 
                                                {
                                                    response.folders.forEach(folder => 
                                                    {
                                                        $(subFolders).append(`
                                                            <div class="py-1 folder" data-path="${folder.path}">
                                                                <div class="col-24 ellipsis folderTitle">${folder.dropdown}<span class="folderView">${folder.name}</span></div>
                                                            </div>
                                                        `);
                                                    });
                                                }
                                            });
                                        }

                                        $(subFolders).addClass("openFolder");
                                        $(this).addClass("fa-caret-down");
                                        $(this).removeClass("fa-caret-right");
                                    }
                                });

                                $("#localFolderStructure").on("click", ".folderView", function ()
                                {
                                    let thisFolder = $(this).parent().parent();

                                    if (!$(this).hasClass("viewingFolder"))
                                    {
                                        $(".folderView").removeClass("viewingFolder");
                                        $(this).addClass("viewingFolder");

                                        let path = $(thisFolder).data("path");
                                        $("#localPath").text(path);

                                        listFiles(folderHandles.get(path));
                                    }
                                });

                                $(document).on("change", "#checkAllLocal", function ()
                                {
                                    if ($(this).prop("checked"))
                                    {
                                        $("#localFiles").find(".fileCheck").prop("checked", true);
                                        $("#localFiles").find(".fileCheck").each(function(checkbox) 
                                        {
                                            let fileID = $(this).parent().parent().data('id');
                                            console.log(fileID);
                                            localFiles[fileID].selected = true;
                                        });
                                    }
                                    else
                                    {
                                        $("#localFiles").find(".fileCheck").prop("checked", false);
                                        $("#localFiles").find(".fileCheck").each(function(checkbox) 
                                        {
                                            let fileID = $(this).parent().parent().data('id');
                                            console.log(fileID);
                                            localFiles[fileID].selected = false;
                                        });
                                    }
                                });

                                $("#localFiles").on("change", ".fileCheck", function ()
                                {
                                    if ($(this).prop("checked"))
                                    {
                                        let fileID = $(this).parent().parent().data('id');
                                        console.log(fileID);
                                        localFiles[fileID].selected = true;
                                    }
                                    else
                                    {
                                        let fileID = $(this).parent().parent().data('id');
                                        console.log(fileID);
                                        localFiles[fileID].selected = false;
                                    }
                                });

                                $(document).on('click', '#pushFiles', async function () 
                                {
                                    let filesToUpload = Object.values(localFiles).filter(file => file.selected);

                                    if (filesToUpload.length === 0)
                                    {
                                        alert('No files selected for upload.');
                                        return;
                                    }

                                    let formData = new FormData();
                                    formData.append('serverDirectory', currentServerDirectory);

                                    filesToUpload.forEach(fileData =>
                                    {
                                        formData.append('files[]', fileData.file, fileData.file.name);
                                    });

                                    $.ajax(
                                    {
                                        url: 'upload-files.php',
                                        type: 'POST',
                                        data: formData,
                                        processData: false,
                                        contentType: false,
                                        dataTye: "json",
                                        success: function (response) 
                                        {
                                            alert('Selected files uploaded successfully!');
                                            getServerFiles(currentServerDirectory);
                                            console.log('Server response:', response);
                                        },
                                        error: function (xhr, status, error) 
                                        {
                                            alert('Failed to upload selected files.');
                                            console.error('Error:', error);
                                        }
                                    });
                                });
                            </script>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="cardHeader flex justify-between items-center">
                                <div class="flex items-center">
                                <span id="serverName"><?= $ftpURI; ?></span>
                                <span class="cardSubHeader ml-2" id="serverPath"><?= $directory; ?></span>
                                </div>
                                <div class="flex gap-1 justify-end">
                                    <button type="button" class="button" id="pushFiles" title="Pull Selected Files"><i class="fas fa-cloud-download-alt"></i></button>
                                    <button type="button" class="button" id="openConnection" title="Connect to server"><i class="fas fa-globe"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <div class="col-16">
                                <div class="card mt-2">
                                    <div class="flex items-center py-2" style="padding-right: 2px;">
                                        <div class="col-12">Name</div>
                                        <div class="col-6">Last Modified</div>
                                        <div class="col-4">Size</div>
                                        <div class="col-2 flex justify-end"><input type="checkbox" class="simpleCheck mr-1" id="checkAllServer"></div>
                                    </div>
                                    <hr>
                                    <div class="scroll-y" id="serverFiles" style="height: 80svh; max-height: 80svh;">
                                    <?php
                                        foreach ($files as $key => $file) 
                                        {
                                    ?>
                                            <div class="flex items-center py-2 file">
                                                <div class="col-12 ellipsis"><i class='fas fa-file-alt'></i>&nbsp; <?= $file->name; ?></div>
                                                <div class="col-6"><?= $file->modified; ?></div>
                                                <div class="col-4"><?= $file->size; ?></div>
                                                <div class="col-2 flex justify-end"><input type="checkbox" class="simpleCheck mr-1 fileCheck"></div>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="card mt-2">
                                    <div class="flex py-2">
                                        <div class="col-24">Folder Structure</div>
                                    </div>
                                    <hr>
                                    <div class="scroll-y" style="height: 80svh; max-height: 80svh;" id="serverFolderStructure">
                                        <div class="py-1 folder" data-path="/">
                                            <div class="col-24 ellipsis folderTitle"><i class='fas fa-caret-right w-10p pr-2 folderDropdown'></i><span class="folderView viewingFolder"><?= $ftpURI; ?></span></div>
                                            <div class="subFolders">
                                                <?php
                                                    foreach ($folders as $key => $folder)
                                                    {
                                                ?>
                                                        <div class="py-1 folder" data-path="<?= $folder->path; ?>">
                                                            <div class="col-24 ellipsis folderTitle"><?= $folder->dropdown; ?><span class="folderView"><?= $folder->name; ?></span></div>
                                                        </div>
                                                <?php
                                                    }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script>
                                $("#serverFolderStructure").on("click", ".folderDropdown", function ()
                                {
                                    let thisFolder = $(this).parent().parent();
                                    let subFolders = $(this).parent().next();

                                    if ($(subFolders).hasClass("openFolder"))
                                    {
                                        $(subFolders).removeClass("openFolder");
                                        $(this).addClass("fa-caret-right");
                                        $(this).removeClass("fa-caret-down");
                                    }
                                    else
                                    {
                                        let exists = $(subFolders).length > 0;

                                        if (!exists)
                                        {
                                            $(thisFolder).append(`<div class="subFolders"></div>`);
                                            subFolders = $(thisFolder).find(".subFolders");

                                            $.ajax(
                                            {
                                                type: 'POST',
                                                url: 'get-sub-folders.php',
                                                dataType: "json",
                                                data: 
                                                {
                                                    directory: $(thisFolder).data("path")
                                                },
                                                success: function(response) 
                                                {
                                                    response.folders.forEach(folder => 
                                                    {
                                                        $(subFolders).append(`
                                                            <div class="py-1 folder" data-path="${folder.path}">
                                                                <div class="col-24 ellipsis folderTitle">${folder.dropdown}<span class="folderView">${folder.name}</span></div>
                                                            </div>
                                                        `);
                                                    });
                                                }
                                            });
                                        }

                                        $(subFolders).addClass("openFolder");
                                        $(this).addClass("fa-caret-down");
                                        $(this).removeClass("fa-caret-right");
                                    }
                                });

                                $("#serverFolderStructure").on("click", ".folderView", function ()
                                {
                                    let thisFolder = $(this).parent().parent();
                                    currentLocalDirectory = $(thisFolder).data("id");

                                    if (!$(this).hasClass("viewingFolder"))
                                    {
                                        $("#serverFolderStructure .folderView").removeClass("viewingFolder");
                                        $(this).addClass("viewingFolder");
                                        $("#serverPath").text($(thisFolder).data("path"));

                                        getServerFiles($(thisFolder).data("path"));
                                    }
                                });

                                $(document).on('click', '#pullFiles', async function () 
                                {
                                    let filesToDownload = $("#serverFiles").find(".fileCheck:checked");

                                    if (filesToDownload.length === 0)
                                    {
                                        alert('No files selected for upload.');
                                        return;
                                    }

                                    let formData = new FormData();
                                    formData.append('serverDirectory', currentServerDirectory);
                                    formData.append('localDirectory', currentLocalDirectory);

                                    filesToDownload.each(file =>
                                    {
                                        formData.append('files[]', $(file).data("path"));
                                    });

                                    $.ajax(
                                    {
                                        url: 'download-files.php',
                                        type: 'POST',
                                        data: formData,
                                        processData: false,
                                        contentType: false,
                                        dataTye: "json",
                                        success: function (response) 
                                        {
                                            alert('Selected files uploaded successfully!');
                                            // getLocalFiles(currentServerDirectory);
                                            console.log('Server response:', response);
                                        },
                                        error: function (xhr, status, error) 
                                        {
                                            alert('Failed to upload selected files.');
                                            console.error('Error:', error);
                                        }
                                    });
                                });

                                function getServerFiles (directory)
                                {
                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'get-folder-files.php',
                                        dataType: "json",
                                        data: 
                                        {
                                            directory: directory
                                        },
                                        success: function(response) 
                                        {
                                            $("#serverFiles").empty();
                                            response.files.forEach(file => 
                                            {
                                                $("#serverFiles").append(`
                                                    <div class="flex items-center py-2 file">
                                                        <div class="col-12 ellipsis"><i class='fas fa-file-alt mr-2'></i>${file.name}</div>
                                                        <div class="col-6">${file.modified}</div>
                                                        <div class="col-4">${file.size}</div>
                                                        <div class="col-2 flex justify-end"><input type="checkbox" class="simpleCheck mr-1 fileCheck"></div>
                                                    </div>
                                                `);
                                            });
                                        }
                                    });
                                }

                                $(document).on("change", "#checkAllServer", function ()
                                {
                                    if ($(this).prop("checked"))
                                    {
                                        $("#serverFiles").find(".fileCheck").prop("checked", true);
                                    }
                                    else
                                    {
                                        $("#serverFiles").find(".fileCheck").prop("checked", false);
                                    }
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer"></div>
        </div>
    </div>
</body>