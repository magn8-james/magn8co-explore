<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_content_block'] == 'add_content_block') {
    $inserted = $scdb->insert('content_blocks', ['title' => $_POST['content_block']]);
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<style>
    .added-settings-full-width {
        width: 100%;
        padding: 20px 20px 5px !important;
        background: #edf1f5;
        border-radius: 0px 0px 30px;
    }

    .added-settings-full-width table {
        width: 100%;
        border-collapse: collapse;
    }

    .added-settings-full-width td,
    .added-settings-full-width th {
        padding: 8px;
        border: 1px solid #ddd;
    }

    .added-settings-full-width .hrs {
        height: 1px;
        background-color: #ddd;
    }
</style>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Content Blocks</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">

                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Content Blocks</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Content Blocks</h4>
                                <h6 class="card-subtitle mt-4">Add a content block on the right hand side of the page to make it appear in the list.</h6>
                                <div class="added-settings-full-width">
                                    <h4><b>Added Content Blocks</b></h4>
                                    <table width="100%">
                                        <?php
                                        $contentBlocks = $scdb->get_results("SELECT * FROM content_blocks");
                                        foreach ($contentBlocks as $cb) { ?>
                                            <tr>
                                                <td width="70%" class="content-cell">
                                                    <span class="content-title"><?php echo $cb->title; ?></span>
                                                    <input type="text" class="form-control edit-input" style="display:none;" value="<?php echo $cb->title; ?>" />
                                                </td>
                                                <td align="center">
                                                    <a href="#" class="edit-btn mr-2" data-id="<?php echo $cb->ID; ?>" style="color: black;cursor: pointer;" title="Edit Content Block"><i class="fas fa-pencil-alt fa-lg"></i></a>
                                                    <a href="#" class="save-btn mr-2" data-id="<?php echo $cb->ID; ?>" style="color: black;cursor: pointer; display:none;" title="Save Content Block"><i class="fas fa-save fa-lg"></i></a>
                                                    <?php if ($cb->active == 1) { ?>
                                                        <a href="deactivate-content-block.php?id=<?php echo $cb->ID; ?>" style="color: #9fc51a;cursor: pointer;" title="Deactivate Content Block"><i class="fas fa-check-circle fa-lg"></i></a>
                                                    <?php } else { ?>
                                                        <a href="activate-content-block.php?id=<?php echo $cb->ID; ?>" style="color: red;cursor: pointer;" title="Activate Content Block"><i class="fas fas fa-ban fa-lg"></i></a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <form class="form-horizontal" method="post">
                                    <p>Add Content Block</p>
                                    <div class="form-group row mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
                                            <input type="text" name="content_block" class="form-control" id="content_block" placeholder="Content Block" required>
                                        </div>
                                    </div>
                                    <div class="form-group row m-b-0">
                                        <button type="submit" name="add_content_block" value="add_content_block" class="btn btn-info btn-md waves-effect waves-light">Add Content Block</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <script>
            $(document).ready(function() {
                function saveTitle(row) {
                    var contentCell = row.find('.content-cell');
                    var titleSpan = contentCell.find('.content-title');
                    var inputField = contentCell.find('.edit-input');
                    var editButton = row.find('.edit-btn');
                    var saveButton = row.find('.save-btn');
                    var newTitle = inputField.val();
                    var contentBlockId = editButton.data('id');

                    console.log("Saving title:", newTitle, "for content block ID:", contentBlockId);

                    $.ajax({
                        url: 'update-content-block.php',
                        type: 'POST',
                        data: {
                            id: contentBlockId,
                            title: newTitle
                        },
                        success: function(response) {
                            console.log("Response from server:", response);
                            if (response === 'success') {
                                titleSpan.text(newTitle);
                                titleSpan.show();
                                inputField.hide();
                                editButton.show();
                                saveButton.hide();
                            } else {
                                alert('Error updating content block.');
                            }
                        }
                    });
                }

                function toggleEditMode(row) {
                    var contentCell = row.find('.content-cell');
                    var titleSpan = contentCell.find('.content-title');
                    var inputField = contentCell.find('.edit-input');
                    var editButton = row.find('.edit-btn');
                    var saveButton = row.find('.save-btn');

                    console.log("Toggling edit mode for row with ID:", editButton.data('id'));

                    titleSpan.toggle();
                    inputField.toggle();
                    inputField.focus();
                    editButton.toggle();
                    saveButton.toggle();

                    // Handle Enter key press
                    inputField.off('keypress').on('keypress', function(e) {
                        if (e.which == 13) {
                            console.log("Enter key pressed");
                            saveTitle(row);
                        }
                    });

                    // // Handle blur event to hide input if user clicks outside
                    // inputField.off('blur').on('blur', function() {
                    //     if (inputField.is(":visible")) {
                    //         titleSpan.show();
                    //         inputField.hide();
                    //         editButton.show();
                    //         saveButton.hide();
                    //     }
                    // });
                }

                // Use event delegation for dynamically shown elements
                $(document).on('click', '.edit-btn', function(event) {
                    event.preventDefault();
                    console.log("Edit button clicked");
                    var row = $(this).closest('tr');
                    toggleEditMode(row);
                });

                $(document).on('click', '.save-btn', function(event) {

                    console.log("Save button clicked");
                    var row = $(this).closest('tr');
                    console.log("Row:", row);
                    saveTitle(row);
                });
            });
        </script>









        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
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
</body>

</html>