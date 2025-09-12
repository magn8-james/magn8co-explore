<div class="p-20 row">
    <div class="col-6">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <form method="POST">
                        <h4 class="card-title section_title">Milestone 2</h4>
                        <?php $picsClaims = $scdb->get_row("SELECT * FROM pics_claims WHERE leadID = '" . $cus['ID'] . "' ORDER BY ID DESC");?>
                        <div class="row row_border mt-3">
                            <div class="col-6"><strong>M2 Claimed? </strong></div>
                            <div class="col-6">
                                <select name="M2Claim" class="form-control">
                                    <option value="" selected>---Please Select---</option>
                                    <option value="Yes" <?php echo stripslashes($picsClaims->M2Claim) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                    <option value="No" <?php echo stripslashes($picsClaims->M2Claim) == "No" ? 'selected' : null; ?>>No</option>
                                </select>
                            </div>
                        </div>
                        <div class="row row_border">
                            <div class="col-6"><strong>M2 Claim Date: </strong></div>
                            <div class="col-6"><input type="date" name="M2ClaimDate" class="form-control" value="<?php echo $picsClaims->M2ClaimDate; ?>"></div>
                        </div>
                        <div class="row row_border">
                            <div class="col-6"><strong>If M2 is not claimed, why? </strong></div>
                            <div class="col-6"><textarea name="M2NoClaim" rows="5" class="form-control" placeholder="Not Provided"><?php echo $picsClaims->M2NoClaim ? stripslashes($picsClaims->M2NoClaim) : null; ?></textarea></div>
                        </div>
                        <div class="row">
                            <button type="submit" class="btn btn-success ml-2 mt-2" name="saveM2" value="saveM2">Save Milestone 2</button>
                        </div>
                    </form>
                </div>
			</div>
		</div>
    </div>
    <div class="col-6">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <form method="POST">
                        <h4 class="card-title section_title">Milestone 3</h4>
                        <div class="row row_border mt-3">
                            <div class="col-6"><strong>M3 Claimed? </strong></div>
                            <div class="col-6">
                                <select name="M3Claim" class="form-control">
                                    <option value="" selected>---Please Select---</option>
                                    <option value="Yes" <?php echo stripslashes($picsClaims->M3Claim) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                    <option value="No" <?php echo stripslashes($picsClaims->M23laim) == "No" ? 'selected' : null; ?>>No</option>
                                </select>
                            </div>
                        </div>
                        <div class="row row_border">
                            <div class="col-6"><strong>M3 Claim Date: </strong></div>
                            <div class="col-6"><input type="date" name="M3ClaimDate" class="form-control" value="<?php echo $picsClaims->M3ClaimDate; ?>"></div>
                        </div>
                        <div class="row row_border">
                            <div class="col-6"><strong>If M3 is not claimed, why? </strong></div>
                            <div class="col-6"><textarea name="M3NoClaim" rows="5" class="form-control" placeholder="Not Provided"><?php echo $picsClaims->M3NoClaim ? stripslashes($picsClaims->M3NoClaim) : null; ?></textarea></div>
                        </div>
                        <div class="row">
                            <button type="submit" class="btn btn-success ml-2 mt-2" name="saveM3" value="saveM3">Save Milestone 3</button>
                        </div>
                    </form>
                </div>
			</div>
		</div>
    </div>
    <div class="col-6">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <form method="POST">
                        <h4 class="card-title section_title">GLA Good Work</h4>
                        <div class="row row_border mt-3">
                            <div class="col-6"><strong>GLA Good Work outcome claimed? </strong></div>
                            <div class="col-6">
                                <select name="GLAGWClaim" class="form-control">
                                    <option value="" selected>---Please Select---</option>
                                    <option value="Yes" <?php echo stripslashes($picsClaims->GLAGWClaim) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                    <option value="No" <?php echo stripslashes($picsClaims->GLAGWClaim) == "No" ? 'selected' : null; ?>>No</option>
                                </select>
                            </div>
                        </div>
                        <div class="row row_border">
                            <div class="col-6"><strong>If GLA Good Work outcome is not being claimed, why? </strong></div>
                            <div class="col-6"><textarea name="GLAGWNoClaim" rows="5" class="form-control" placeholder="Not Provided"><?php echo $picsClaims->GLAGWNoClaim ? stripslashes($picsClaims->GLAGWNoClaim) : null; ?></textarea></div>
                        </div>
                        <div class="row">
                            <button type="submit" class="btn btn-success ml-2 mt-2" name="saveGLAGW" value="saveGLAGW">Save GLA Good Work</button>
                        </div>
                    </form>
                </div>
			</div>
		</div>
    </div>
</div>