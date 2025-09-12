<div class="row p-20">
    <div class="col-sm-4">
		<div class="card">
    		<div class="card-body">
        <div class="policy_side">
            <h4 class="card-title section_title">Add a Document</h4>
            <p class="mt-3">Upload a document against this customer:</p>
            <form method="post" enctype="multipart/form-data">
                <input type="file" name="fileToUpload" class="dropify">
                <div class="form-group" style="margin-top: 20px">
                    <label class="form-label">Document Name</label>
                    <input type="text" name="doc_name" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-md btn-success mt-4" name="add_document" value="add_document">Add Document</button>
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
                <?php $docs = $scdb->get_results("SELECT * FROM learner_docs WHERE leadID = '".$cus['ID']."'"); 
                    foreach ($docs as $doc) { ?>
					<tr>
                        <td><?php echo $doc->displayName; ?></td>
                        <td><?php $users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$doc->agentID."'", ARRAY_A)[0];
                			$username = $users['firstName']." ".$users['lastName'];	
                			echo $username;?>
						</td>
                        <td><?php echo date('d/m/Y', strtotime($doc->uploadDate));?></td>
                        <td>
                            <a href="uploaded_docs/<?php echo $doc->docName; ?>" title="view document" style="margin-right: 15px;" target="_blank"><i class="fas fa-search fa-lg"></i></a>
                            <a href="del-candidate-document.php?id=<?php echo $doc->ID;?>" style="cursor: pointer;color:red;" class="delete" title="delete document" data-href="del-candidate-document.php?id=<?php echo $doc->ID;?>"><i class="fas fa-trash-alt fa-lg"></i></a>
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