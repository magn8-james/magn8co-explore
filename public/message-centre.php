<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';

$fid = isset($_GET['fid']) ? $_GET['fid'] : 0;
$currentFolder = $fid != 0 ? $scdb->get_var("SELECT name FROM email_folders WHERE ID = '" . $fid . "';") : "Message Centre";
$parentFolder = $scdb->get_var("SELECT folderID FROM email_folders WHERE ID = '" . $fid . "';");

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_folder'] == 'add_folder') 
{
	$insertArgs =
    [
        'name' => $_POST['folderName'],
        'folderID' => $fid
    ];
    
    $inserted = simpleInsert("email_folders", $insertArgs);
}

$emails = $scdb->get_results("SELECT * FROM emails WHERE folderID = '" . $fid . "' AND active = 1 ORDER BY subject ASC");
$folders = $scdb->get_results("SELECT * FROM email_folders WHERE folderID = '" . $fid . "' ORDER BY name ASC");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="dist/css/custom.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Message Centre</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Message Centre");
                    bread_button("Manage Flags", "manage-flags.php", "fa-flag");
                    close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title d-flex justify-content-between">
                                    <span><?php echo $currentFolder; ?></span>
                                    <?php 
                                        if ($fid != 0)
                                        {
                                    ?>
                                            <a href="message-centre.php?fid=<?php echo isset($parentFolder) ? $parentFolder : 0; ?>">
                                                <i class="fas fa-hand-point-up fa-lg" title="Exit Folder" style="color: white;"></i>
                                            </a>
                                    <?php
                                        }
                                    ?>
                                </h4>
                                <a href="create-email.php?fid=<?php echo $fid; ?>">
                                    <button type="button" class="btn btn-md btn-info">Create Message</button>
                                </a>
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Type</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($folders as $folder) 
                                                {
                                                    $messageNum = $scdb->get_var("SELECT COUNT(*) FROM emails WHERE folderID = '" . $folder->ID . "';");
                                                    $folderNum = $scdb->get_var("SELECT COUNT(*) FROM email_folders WHERE folderID = '" . $folder->ID . "';");
                                            ?>
                                                    <tr>
                                                        <td><i class="fas fa-lg fa-folder mr-2"></i><a href="message-centre.php?fid=<?php echo $folder->ID; ?>" title="Open Folder"><?php echo $folder->name; ?></a></td>
                                                        <td><?php echo $folderNum; ?> folder<?php echo $folderNum != 1 ? "s" : null; ?>, <?php echo $messageNum; ?> message<?php echo $messageNum != 1 ? "s" : null; ?></td>
                                                        <td class="d-flex justify-content-between">
                                                            <div class="col-8">
                                                                <select name="moveInto" class="form-control moveInto">
                                                                    <option value="" selected>--- Move Into ---</option>
                                                                    <?php
                                                                        $nextFolders = $scdb->get_results("SELECT * FROM email_folders WHERE folderID = '" . $fid . "' AND ID <> '" . $folder->ID . "';");
                                                                        foreach ($nextFolders as $folder)
                                                                        {
                                                                    ?>
                                                                            <option value="<?php echo $folder->ID; ?>"><?php echo $folder->name; ?></option>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <?php 
                                                                if ($fid != 0)
                                                                {
                                                            ?>  
                                                                    <div class="col-2 d-flex flex-column justify-content-center">
                                                                        <input type="text" class="hidden" value="<?php echo $folder->ID; ?>" hidden>
                                                                        <input type="text" class="hidden" value="folder" hidden>
                                                                        <i class="fas fa-lg fa-share-square moveUp text-right" title="Move folder up a level"></i>
                                                                    </div>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                    </tr>
                                            <?php 
                                                } 

                                                foreach ($emails as $email) 
                                                {
                                                    $type = $scdb->get_var("SELECT emType FROM email_types WHERE ID = '" . $email->emType . "';");
                                                    $st = $scdb->get_results("SELECT * FROM status WHERE ID = '" . $email->statusID . "'", ARRAY_A)[0];
                                                    $status = $st['status'];
                                                    switch ($email->format)
                                                    {
                                                        case "E":
                                                            $icon = "envelope";
                                                            break;
                                                        case "E&S":
                                                            $icon = "comments";
                                                            break;
                                                        case "S":
                                                            $icon = "phone";
                                                            break;
                                                    }
                                            ?>
                                                    <tr>
                                                        <td><i class="fas fa-lg fa-<?php echo $icon; ?> mr-2"></i><a href="edit-email.php?eid=<?php echo $email->ID; ?>" title="Edit Email"><?php echo $email->title; ?></a></td>
                                                        <td><?php echo $type; ?></td>
                                                        <td class="d-flex justify-content-between">
                                                            <div class="col-8">
                                                                <select name="moveInto" class="form-control moveInto">
                                                                    <option value="" selected>--- Move Into ---</option>
                                                                    <?php
                                                                        $nextFolders = $scdb->get_results("SELECT * FROM email_folders WHERE folderID = '" . $fid . "';");
                                                                        foreach ($nextFolders as $folder)
                                                                        {
                                                                    ?>
                                                                            <option value="<?php echo $folder->ID; ?>"><?php echo $folder->name; ?></option>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-2 d-flex flex-column justify-content-center">
                                                                <input type="text" class="hidden" value="<?php echo $email->ID; ?>" hidden>
                                                                <input type="text" class="hidden" value="email" hidden>
                                                                <?php 
                                                                    if ($fid != 0)
                                                                    {
                                                                ?>
                                                                        <i class="fas fa-lg fa-share-square moveUp text-right" title="Move message up a level"></i>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php 
                                                } 
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        function incrementString(inputString, typeToIncrement) 
                        {
                            let parts = inputString.split(', ');
                            let messages = 0;
                            let folders = 0;

                            parts.forEach(function(part) 
                            {
                                if (part.includes('message')) 
                                {
                                    messages = parseInt(part);
                                } 
                                else if (part.includes('folder')) 
                                {
                                    folders = parseInt(part);
                                }
                            });

                            if (typeToIncrement === 'email') 
                            {
                                messages += 1;
                            } 
                            else if (typeToIncrement === 'folder') 
                            {
                                folders += 1;
                            }

                            return `${folders} folders, ${messages} messages`;
                        }

                        $(document).ready(function() 
                        {
                            $("body").on("change", "select.moveInto", function()
                            {
                                let select = $(this);
                                let itemID = $(this).parent().next().children().first().val();
                                let itemType = $(this).parent().next().children().first().next().val();
                                let newFolder = $(this).val();
                                console.log(itemID);
                                console.log(itemType);
                                console.log(newFolder);

                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'move-item-into-folder.php',
                                    data: 
                                    {
                                        itemType: itemType,
                                        itemID: itemID,
                                        newFolder: newFolder
                                    },
                                    success: function(response) 
                                    {
                                        $(select).parent().parent().parent().remove();
                                        $('input[value="folder"]').each(function() 
                                        {
                                            let previousElement = $(this).prev();

                                            if (previousElement.is('input') && previousElement.val() == newFolder) 
                                            {
                                                let matchingElement = previousElement.parent().parent().prev();
                                                matchingElement.text(incrementString(matchingElement.text(), itemType));
                                            }
                                        });
                                    }
                                });
                            });
                        });
                        
                        $(document).ready(function() 
                        {
                            $("body").on("click", ".moveUp", function()
                            {
                                let icon = $(this);
                                let itemID = $(this).prev().prev().val();
                                let itemType = $(this).prev().val();
                                let newFolder = <?php echo isset($parentFolder) ? $parentFolder : 0; ?>;
                                console.log(newFolder);

                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'move-item-into-folder.php',
                                    data: 
                                    {
                                        itemType: itemType,
                                        itemID: itemID,
                                        newFolder: newFolder
                                    },
                                    success: function(response) 
                                    {
                                        $(icon).parent().parent().parent().remove();
                                    }
                                });
                            });
                        });
                    </script>

                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Create Folder</h4>
                                <form method="POST">
                                    <div class="form-group row mb-0">
                                        <div class="col-sm-12">
                                            <label for="folderName" class="col-sm-12 control-label mb-0">Folder Name</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-folder"></i></span></div>
                                                <input type="text" name="folderName" class="form-control" placeholder="Folder Name...">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-md btn-info mt-2" name="add_folder" value="add_folder">Create Folder</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": 
                [
                    [1, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>