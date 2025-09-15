<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$tutorID = isset($_GET['id']) ? intval($_GET['id']) : 0;
$users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $auid . "'", ARRAY_A)[0];
$username = $users['firstName'] . " " . $users['lastName'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_document'])) {
    if (isset($_FILES['fileToUpload']['name']) && $_FILES['fileToUpload']['size'] > 0) 
    {
        $doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        $fileName = uploadFile($_FILES["fileToUpload"], "/tutor_docs/");

        if ($fileName) 
        {
            $uploadedBy = $username;
            $inserted = $scdb->insert('tutor_documents', 
            [
                'documentName' => $doc_title,
                'documentLink' => $fileName,
                'tutorID' => $tutorID,
                'uploadedBy' => $username,
                'dateUploaded' => date('Y-m-d')
            ]);
        } 
        else 
        {
            echo "Sorry, there was an error uploading your file.";
        }
    } 
    else 
    {
        echo "No file was uploaded.";
    }
}


get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>

        <div class="row p-20">
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <div class="policy_side">
                            <h4 class="card-title section_title">Add a Document</h4>
                            <p class="mt-3">Upload a document against this tutor:</p>
                            <form method="post" enctype="multipart/form-data">
                                <input type="file" name="fileToUpload" class="dropify">
                                <div class="form-group" style="margin-top: 20px">
                                    <label class="form-label">Document Name</label>
                                    <input type="text" name="doc_name" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-md btn-success mt-4" name="add_document"
                                    value="add_document">Add Document</button>
                                <a href="view-accounts.php" class="btn btn-md btn-danger mt-4">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="card">
                    <div class="card-body">
                        <div class="policy_side">
                            <h4 class="card-title section_title">Documents</h4>
                            <table id="documents-table" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Document</th>
                                        <th>Uploaded By</th>
                                        <th>Date</th>
                                        <th>Tools</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $docs = $scdb->get_results("SELECT * FROM tutor_documents WHERE tutorID = '" . $tutorID . "'");
                                    foreach ($docs as $doc) {
                                        ?>
                                        <tr>
                                            <td><?php echo $doc->documentName; ?></td>
                                            <td><?php echo $doc->uploadedBy; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($doc->dateUploaded)); ?></td>
                                            <td>
                                                <a href="#" class="viewFile" data-path="<?= $doc->documentLink; ?>" title="view document"
                                                    style="margin-right: 15px;"><i
                                                        class="fas fa-search fa-lg"></i></a>
                                                <?php if (!$doc->deleteDate || date("Y-m-d H:i:s") >= date('Y-m-d H:i:s', strtotime($doc->deleteDate))) { ?>
                                                    <a href="del-tutor-document.php?id=<?php echo $doc->ID; ?>&tutorID=<?php echo $tutorID; ?>"
                                                        style="cursor: pointer;color:red;" class="delete"
                                                        title="delete document"><i class="fas fa-trash-alt fa-lg"></i></a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).on("click", ".viewFile", function() 
            {
                let filepath = $(this).data("path");

                $.ajax(
                {
                    type: 'POST',
                    url: 'create-file-pointer.php',
                    data: 
                    {
                        filepath: filepath
                    },
                    success: function(code) 
                    {
                        $(location).attr('href', "file-viewer.php?id=" + code);
                    }
                });
            });
        </script>

        <footer class="footer">
            <?php include ("inc/footer-text.php"); ?>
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script>
        $(function () {
            $(".select2").select2();
            $('.dropify').dropify();
        });
    </script>
</body>