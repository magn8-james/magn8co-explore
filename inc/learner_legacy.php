<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Learner Legacy</h4>
                     <div class="row mt-3 align-items-center">
                        <div class="col-3">
                            <b>Exported/Withheld Tag (Non-ILR): </b>
                        </div>
                        <div class="col-3">
                            <b>SCCB Tag: </b>
                        </div>
                        <div class="col-3">
                            <b>Is the learner transferring to another cohort? </b>
                        </div>
                        <div class="col-3">
                            <b>Qualified By: </b>
                        </div>
                    </div>
                    <?php $picsLegacy = $scdb->get_row("SELECT * FROM pics_legacy WHERE leadID = '" . $cus['ID'] . "' ORDER BY ID DESC");?>
                    <form method="POST">
                        <div class="row mt-3 align-items-center">
                            <div class="col-3">
                                <select name="expWithheldTagNonILR" class="form-control">
                                    <option value="" selected>---Please Select---</option>
                                    <option value="Withheld" <?php echo stripslashes($picsLegacy->expWithheldTagNonILR) == "Withheld" ? 'selected' : null; ?>>Withheld</option>
                                    <option value="Exported" <?php echo stripslashes($picsLegacy->expWithheldTagNonILR) == "Exported" ? 'selected' : null; ?>>Exported</option>
                                </select>
                            </div>
                            <div class="col-3">
                                <input type="text" name="SCCBTag" class="form-control" value="<?php echo stripslashes($picsLegacy->SCCBTag); ?>" placeholder="Not Provided">
                            </div>
                            <div class="col-3">
                                <select name="transfer" class="form-control">
                                    <option value="" selected>---Please Select---</option>
                                    <option value="Yes" <?php echo stripslashes($picsLegacy->transfer) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                    <option value="No" <?php echo stripslashes($picsLegacy->transfer) == "No" ? 'selected' : null; ?>>No</option>
                                </select>
                            </div>
                            <div class="col-3">
                                <input type="text" name="qualBy" class="form-control" value="<?php echo stripslashes($picsLegacy->qualBy); ?>" placeholder="Not Provided">
                            </div>
                        </div>
                        <div class="row">
                            <button type="submit" class="btn btn-success ml-2 mt-2" name="saveLegacy" value="saveLegacy">Save Legacy</button>
                        </div>
                    </form>
                    <hr>
                </div>
			</div>
		</div>
    </div>
</div>