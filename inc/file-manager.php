<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_item'])) 
{
    $deleted = $scdb->query("DELETE FROM funder_files WHERE ID = '" . $_POST['delete_item'] . "';");
}
?>
<div class="row mt-2">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Upload File</h4>
                <form method="post" enctype="multipart/form-data">
                    <input type="file" name="fileToUpload" class="dropify">
                    <hr class="mt-2 mb-0">
                    <div class="row py-2">
                        <div class="col-4 d-flex align-items-center"><strong>File Name:</strong></div>
                        <div class="col-8">
                            <input type="text" name="fileName" class="form-control" placeholder="File Name..." required>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row py-2">
                        <div class="col-4 d-flex align-items-center"><strong>Upload:</strong></div>
                        <div class="col-8">
                            <button type="submit" class="btn btn-block btn-success" name="add_file" value="add_file">Upload File</button>
                        </div>
                    </div>
                    <hr class="my-0">
                </form>
            </div>
        </div>
    </div>
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Funder Files</h4>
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
                        <?php
                            $files = $scdb->get_results("SELECT * FROM funder_files WHERE funderID = '" . $funderID . "';");
                            foreach ($files as $file) 
                            {
                                $uploadedBy = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $file->uploadedBy . "';");
                        ?>
                                <tr>
                                    <td><?= $file->name; ?></td>
                                    <td><?= $uploadedBy; ?></td>
                                    <td><?= date("jS M Y", $file->uploadedAt); ?></td>
                                    <td>
                                        <a href="#" style="cursor: pointer; color:black;" class="viewFile" data-path="<?= $file->docPath; ?>" title="View Document"><i class="fas fa-search fa-lg"></i></a> | 
                                        <a style="cursor: pointer; color:red;" class="deleteFile" data-id="<?= $file->ID; ?>" title="Delete"><i class="fas fa-trash fa-lg"></i></a>
                                    </td>
                                </tr>

                        <?php
                            }
                        ?>
                    </tbody>
                </table>

                <div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-sm modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title">Confirm Delete</h5>
                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete this file/folder?
                            </div>
                            <div class="modal-footer">
                                <form method="POST">
                                    <input type="hidden" name="delete_item" id="deleteItemPath">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .dropify-wrapper .dropify-message span.file-icon
        {
            font-size: 30px;
        }

        .upload-form {
            margin-top: 20px;
        }

        .upload-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .upload-form input[type="submit"] {
            margin-top: 5px;
        }

        .message {
            margin-top: 10px;
            padding: 10px;
            border-radius: 5px;
        }

        .error {
            background-color: #fdd;
            border: 1px solid #f00;
            color: #f00;
        }

        .success {
            background-color: #dfd;
            border: 1px solid #0c0;
            color: #0c0;
        }
    </style>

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

        $(document).on("click", ".deleteFile", function() {
            let path = $(this).data("id");
            $("#deleteItemPath").val(path);
            $("#deleteConfirmModal").modal("show");
        });
    </script>
</div>