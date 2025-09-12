<div class="row mt-2">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Add a Document</h4>
                    <form method="post" enctype="multipart/form-data">
                        <input type="file" name="fileToUpload" class="dropify">
                        <hr class="mt-2 mb-0">
                        <div class="row py-2">
                            <div class="col-4 d-flex align-items-center"><strong>Name:</strong></div>
                            <div class="col-8">
                                <input type="text" name="doc_name" class="form-control" placeholder="Document Name..." required>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-4 d-flex align-items-center"><strong>Expires:</strong></div>
                            <div class="col-8">
                                <input type="date" name="docExpiry" class="form-control">
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-4 d-flex align-items-center"><strong>Upload:</strong></div>
                            <div class="col-8">
                                <button type="submit" class="btn btn-block btn-success" name="add_document" value="add_document">Add Document</button>
                            </div>
                        </div>
                        <hr class="my-0">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Documents</h4>
                    <table id="documents-table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Uploaded By</th>
                                <th>Upload On</th>
                                <th>Expiry</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $docs = $scdb->get_results("SELECT * FROM employer_documents WHERE empID = '" . $eid . "' AND active = 1;");
                                foreach ($docs as $doc) 
                                {
                            ?>
                                    <tr>
                                        <td><a href="#" title="view document" class="viewFile" data-path="<?= $doc->docName; ?>"><strong><?= $doc->displayName; ?></strong></a></td>
                                        <td>
                                            <?php
                                                $user = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS `fullName` FROM admin_users WHERE userID = '" . $doc->agentID . "'");
                                                echo stripslashes($user);
                                            ?>
                                        </td>
                                        <td><?= date('jS M Y', strtotime($doc->uploadDate)); ?></td>
                                        <td><?= $doc->expiry ? date('jS M Y', $doc->expiry) : "None"; ?></td>
                                        <td>
                                            <?php
                                                if ($aul == 1) 
                                                {
                                            ?>
                                                    <a href="del-employer-doc.php?eid=<?php echo $eid; ?>&did=<?php echo $doc->ID; ?>" style="cursor: pointer;color:red;" title="Delete Document"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a>
                                            <?php
                                                }
                                            ?>
                                        </td>
                                    </tr>
                            <?php
                                }
                            ?>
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>