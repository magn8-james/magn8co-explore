<?php 
    include 'load-hub.php'; 
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);
    
    $icon_path = 'assets/images/magn8-favicon.png';
    $title = 'Magn8 Hub | powered by magn8';

    $id = $_GET['id'];
    $client = $scdb->get_row("SELECT * FROM supportClients WHERE ID = " . $id . ";");

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['uploadFile'] == 'uploadFile')
    {
        if ($_FILES['submission']['size'] > 0)
        {
            $rand = rand(10001,99999);
            $filename = isset($_POST['filename']) ? addslashes($_POST['filename']) : "Document";
            move_uploaded_file($_FILES["submission"]["tmp_name"], "uploaded_docs/" . $rand . "_client_" . $id . "_" . $_FILES["submission"]["name"]);
            $filename_use = $rand . "_client_" . $id . "_" . $_FILES["submission"]["name"];

            $filename = isset($_POST['filename']) ? addslashes($_POST['filename']) : "";
            $fileType = isset($_POST['fileType']) ? addslashes($_POST['fileType']) : "";

            $inserted = $scdb->insert('client_documents',
            [
                "clientID" => $id, 
                "name" => $filename, 
                "filePath" => $filename_use, 
                "type" => $fileType, 
                "uploadTime" => time()
            ]);

            header("Location: client-documents.php?id=" . $id);
        } 
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $icon_path ?>">
    <title><?php echo $title ?></title>
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="dist/css/style.min.css" rel="stylesheet">
    <link href="dist/css/hub.css" rel="stylesheet">
	<link href="assets/node_modules/chartist-js/dist/chartist.min.css" rel="stylesheet">
    <link href="assets/node_modules/chartist-js/dist/chartist-init.css" rel="stylesheet">
    <link href="assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
    <link href="assets/node_modules/css-chart/css-chart.css" rel="stylesheet">
    <link rel="stylesheet" href="/dist/css/dropify.min.css">
</head>
<body>
    <div class="hubNav">
        <img src="assets/images/system-logo.jpg" alt="Magn8 Logo">
        <div class="navItems">
            <a href="hub.php" class="navItem" id="portalNavItem">Portal</a>
            <a href="hub.php" class="navItem navCurrent" id="dashboardNavItem">Dashboard</a>
            <a href="hub.php" class="navItem" id="workflowNavItem">Workflow</a>
            <a href="hub.php" class="navItem" id="calendarNavItem">Calendar</a>
            <a href="hub.php" class="navItem" id="libraryNavItem">Library</a>
        </div>
    </div>

    <div class="row mt-2 ml-2 mr-2 justify-content-between">
        <div class="col-10">
            <h2><span class="hubAbbr"><?php echo $client->name . " Documents"; ?></h2>
        </div>
        <div class="col-2 d-flex justify-content-end">
            <a href="view-client.php?id=<?php echo $id; ?>"><button type="button" class="btn btn-info btn-hub">View Client</button></a>
        </div>
    </div>

    <div class="row mt-2 ml-2">
        <div class="col-sm-8">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Documents</h3>
                    </div>
                    <table id="usersTable" class="table display table-bordered table-striped hubTable">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Type</th>
                                <th>Uploaded</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $documents = $scdb->get_results("SELECT * FROM client_documents WHERE clientID = '" . $id . "';");
                                foreach ($documents as $document) 
                                {
                            ?>
                                    <tr>
                                        <td><a href="<?php echo $document->filePath; ?>" style="color: white;"><?php echo $document->name; ?></a></td>
                                        <td><?php echo $document->type; ?></td>
                                        <td><?php echo date("jS F Y", $document->uploadTime); ?></td>
                                        <td><a href="del-client-document.php?id=<?php echo $document->ID; ?>"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a></td>
                                    </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Upload Document</h3>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="file" name="submission" class="form-control dropify">
                        <div class="form-group row mb-0">
                            <div class="col-sm-12">
                                <label for="filename" class="col-sm-12 control-label mt-2 mb-0">File Name</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
                                    <input type="text" name="filename" class="form-control" placeholder="File Name" required>
                                </div>
                                <label for="fileType" class="col-sm-12 control-label mt-2 mb-0">File Type</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                    <select name="fileType" class="form-control">
                                        <option value="" selected>--- Please Select ---</option>
                                        <option value="Contract">Contract</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="uploadFile" value="uploadFile" class="btn btn-md btn-info btn-hub mt-3">Upload Document</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(".navItem").click(function(e)
        {
            let newName = $(e.target).attr('id');
            setPage(newName);
        });

        function setPage (pageName) 
        {
            $.ajax(
            {
                url:"setHubPage.php",
                type:'post',
                data:
                {
                    pageName: pageName
                }
            });
        };
    </script>

    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>
	<script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
	<script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>
    <script src="/dist/js/dropify.min.js"></script>
    <script>
        $(function () 
        {
            $('.dropify').dropify();
        });
    </script>
</body>