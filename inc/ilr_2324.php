<div class="row">
    <div class="col-12 col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-7 text-left">
                        <h4 class="card-title">ILR Learners (2324)</h4>
                        <h6 class="card-subtitle">Below is a list of the Learners added to the ILR.</h6>
                    </div>
                    <div class="col-5 text-right">
                        <a href="generate_ilr_xml_2324.php">
                            <button type="button" class="btn btn-md btn-success">Export ILR</button>
                        </a>
                    </div>
                </div>

                <div class="table-responsive m-t-40">
                    <table class="table display table-bordered table-striped example">
                         <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>ULN</th>
                                <th>Aims</th>
                                <th>Added to ILR</th>												
                                <th>Last Update</th>
                                <th></th>
                            </tr>
                        </thead>
                       <tbody>
                            <?php 
                            $apps = $scdb->get_results("SELECT * FROM on_ilr");
                            foreach($apps as $app){
                                $cus = getCustomer($app->learnerID);
                                $aimCnt = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE onIlrID = '".$app->ID."' AND active = '1' AND fundYear = '2324'");
								$fundYear = $scdb->get_var("SELECT fundYear FROM on_ilr_aims WHERE onIlrID = '".$app->ID."' AND active = '1' AND fundYear = '2324'");
								if($fundYear){
                            ?>
                            <tr>
                                <td><?php echo $cus['firstName']." ".$cus['lastName'];?></td>
                                <td><?php echo $cus['emailAddress'];?></td>
                                <td><?php echo $app->uln;?></td>
                                <td><?php echo $aimCnt;?></td>
                                <td><?php echo date('d/m/Y',strtotime($app->createDate));?></td>												
                                <td><?php echo date('d/m/Y',strtotime($app->dateUpdated));?></td>
                                <td align="center"><a href="get-edit-ilr-learner.php?id=<?php echo $cus['ID'];?>" title="view profile"><i class="fas fa-search fa-lg"></i></a></td>
                            </tr>
                            <?php }} ?>											
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>