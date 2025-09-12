<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$startmonth = date('Y-m-01');
$i = isset($_GET['i']) ? $_GET['i'] : 0;
$tm = date('Y-m',strtotime($startmonth."-$i months"));
$title = date('F Y',strtotime($tm));

$lsourses = "'32','33','34','35','36'";

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Marketing Performance</p>
        </div>
    </div>
	
    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
				
                <div class="row page-titles">
					<!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>Marketing Performance</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Marketing Performance</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
								<div class="row align-items-end">
									<div class="col-12 col-md-8">
                                         <h1><?php echo $title;?></h1>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <h3 class="mt-2">Choose Month</h3>
                                        <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                            <?php
                                            $j = 0;
                                            $jm = date('Y-m',strtotime($startmonth));
                                            var_dump($startmonth, $fixedmonth);
                                            while ($jm != '2022-10'){
                                                $jumpmonth = date('M Y',strtotime($jm));?>
                                                <option value="marketing-performance.php?i=<?php echo $j;?>" <?php if($i == $j){?>selected<?php } ?>><?php echo $jumpmonth;?></option>
                                                <?
                                                $j++;
                                                $jm = date('Y-m',strtotime($startmonth."-$j months"));
                                            }
                                            ?>			
                                        </select>
                                    </div>
								</div>
                                <div class="table-responsive m-t-40" style="overflow-x;scroll;">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
												<th colspan="2">&nbsp;</th>
												<th colspan="3" style="text-align:center;min-width:150px;border-right:2px solid;background:#5ba9ed;color: white;">Performance</th>
                                                <th colspan="1" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;background: #eaeaea;">Google</th>	
												<th colspan="1" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;background: #eaeaea;">Instagram</th>
												<th colspan="1" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;background: #eaeaea;">Facebook</th>
												<th colspan="1" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;background: #eaeaea;">TikTok</th>
												<th colspan="1" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;background: #eaeaea;">Twitter</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                        </tfoot>
                                        <tbody>
											<tr>
												<td colspan="2"></td>
												<th style="border-left:2px solid #000000;text-align:center;min-width:100px;">Total Leads</th>
												<th style="text-align:center;min-width:100px;">Total Spend</th>
												<th align="center" style="border-right:2px solid #000000;text-align:center;min-width:150px;">Ave CPL</th>
												
												<th align="center" style="text-align:center;min-width:150px;">Spend</th>

												
												<th align="center" style="text-align:center;min-width:150px;">Spend</th>
<!--
                                                <th align="center" style="text-align:center;min-width:150px;">Leads</th>
												
												<th align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">CPL</th>
-->
												<th align="center" style="text-align:center;min-width:150px;">Spend</th>
<!--
                                                <th align="center" style="text-align:center;min-width:150px;">Leads</th>
												<th align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">CPL</th>
-->
												
												<th align="center" style="text-align:center;min-width:150px;">Spend</th>
												<th align="center" style="text-align:center;min-width:150px;">Spend</th>
<!--
                                                <th align="center" style="text-align:center;min-width:150px;">Leads</th>
												<th align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">CPL</th>
-->
												


											</tr>
											<?php
											$day = date('Y-m-01',strtotime($tm));
											$lastDay = date('Y-m-t',strtotime($tm));
											$i = 1;
											$j = 0;
											while($day<=$lastDay){
											$checkday = date('Y-m-d',strtotime($day));
											$firstday = date('Y-m-d',strtotime($day."-$j days"));?>											
											<tr>
												<td><?php echo date('D',strtotime($day));?></td>
												<td><?php echo date('jS',strtotime($day));?></td>
												<?php
  
                                                   
														
														?>												
														<td align="center" style="border-left:2px solid #000000;">0</td>
														
														<td align="center">&pound;<?php echo number_format(0,2);?></td>
														<td align="center" style="border-right:2px solid #000000;">&pound;<?php echo number_format(0,2);?></td>
														
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format(0,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $google_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($google_cpl,2);?></td>
-->
												
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format(0,2);?></td>
												<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format(0,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $instagram_cnt;?><0/td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($insta_cpl,2);?></td>
-->
												
														
												
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format(0,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $tiktok_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($tiktok_cpl,2);?></td>
-->
														
												<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format(0,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $facebook_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($fb_cpl,2);?></td>
-->
												
												
											</tr>
											<?php 
											if(date('D',strtotime($day))=='Sun' || $day == $lastDay){?>
                                                <tr style="background:#5f9ea0;color: white;font-weight: 500;">
                                                    <td colspan="2">WEEKLY</td>
													
  
                                                        
														<td align="center" style="border-left:2px solid #000000;"><?php echo $leads;?></td>
														
														<td align="center">&pound;<?php echo number_format($total_spend,2);?></td>
														<td align="center" style="border-right:2px solid #000000;">&pound;<?php echo number_format($cpl,2);?></td>
														
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($google_spend,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $google_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($google_cpl,2);?></td>
-->
												
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($insta_spend,2);?></td>
													<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($insta_spend,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $instagram_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($insta_cpl,2);?></td>
-->
												
														
												
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($tiktok_spend,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $tiktok_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($tiktok_cpl,2);?></td>
-->
													
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($fb_spend,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $facebook_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($fb_cpl,2);?></td>
-->
												
                                                </tr>
												 
											<?php	
												$i = 1;
												$j = 0;
											} else {
												$i++;
												$j++;
											}
											if($day == $lastDay){?>
												<tr style="background:#9b1212;color: white;font-weight: 500;">
                                                    <td colspan="2" >OVERALL</td>
													<?php
  
                                                        $artcnt = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%'");
                                                        if($artcnt>0){
                                                            $leads = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%'");
														$man_leads = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND location = '4'");
															$stock_leads = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND location = '5'");
															$bolt_leads = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND location = '3'");
															$leeds_leads = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND location = '12'");
															$liv_leads = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND location = '13'");
															$can_leads = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND location = '14'");
														$rev = $scdb->get_var("SELECT SUM(fullCost) FROM truk_customer WHERE createDate LIKE '".$tm."%'");
														$fb_spend = $scdb->get_var("SELECT SUM(facebook) FROM marketing_spend WHERE businessID = '1' AND spendDate LIKE '".$tm."%'");
														$insta_spend = $scdb->get_var("SELECT SUM(instagram) FROM marketing_spend WHERE businessID = '1' AND spendDate LIKE '".$tm."%'");
														$google_spend = $scdb->get_var("SELECT SUM(google) FROM marketing_spend WHERE businessID = '1' AND spendDate LIKE '".$tm."%'");
														$tiktok_spend = $scdb->get_var("SELECT SUM(tiktok) FROM marketing_spend WHERE businessID = '1' AND spendDate LIKE '".$tm."%'");
														$staff_spend = $scdb->get_var("SELECT SUM(staff) FROM marketing_spend WHERE businessID = '1' AND spendDate LIKE '".$tm."%'");
														$total_spend = $fb_spend+$insta_spend+$google_spend+$tiktok_spend+$staff_spend;
														$cpl = $total_spend/$leads;
														$alv = $rev/$leads;
														$cost_per = ($cpl/$alv)*100;
														
														$instagram_cnt = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND sourceID = '9'");
                                                        $google_cnt = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND sourceID IN (".$google.")");
                                                        $facebook_cnt = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND sourceID = '5'");
                                                        $tiktok_cnt = $scdb->get_var("SELECT COUNT(*) FROM truk_customer WHERE createDate LIKE '".$tm."%' AND sourceID = '14'");
														
														$fb_cpl = $fb_spend / $facebook_cnt;
														$insta_cpl = $insta_spend / $instagram_cnt;
														$google_cpl = $google_spend / $google_cnt;
														$tiktok_cpl = $tiktok_spend / $tiktok_cnt;
															
															?>	
															<td align="center" style="border-left:2px solid #000000;"><?php echo $leads;?></td>
														
														<td align="center">&pound;<?php echo number_format($total_spend,2);?></td>
														<td align="center" style="border-right:2px solid #000000;">&pound;<?php echo number_format($cpl,2);?></td>

														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($google_spend,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $google_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($google_cpl,2);?></td>
-->
														
												
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($insta_spend,2);?></td>
													<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($insta_spend,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $instagram_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($insta_cpl,2);?></td>
-->
												
														
												
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($tiktok_spend,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $tiktok_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($tiktok_cpl,2);?></td>
-->
													
														<td align="center" style="text-align:center;min-width:150px;">&pound;<?php echo number_format($fb_spend,2);?></td>
<!--
                                                        <td align="center" style="text-align:center;min-width:150px;"><?php echo $facebook_cnt;?></td>
                                                        <td align="center" style="text-align:center;min-width:150px;border-right:1px solid #cddc39;">&pound;<?php echo number_format($fb_cpl,2);?></td>
-->

                                                    <?php } ?>											
                                                </tr>
												
											<?php }
											$day = date('Y-m-d',strtotime($day."+1 day"));					 
											} ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
		});
    </script>
</body>

</html>