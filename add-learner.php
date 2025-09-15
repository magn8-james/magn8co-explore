<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
   	$inserted = $scdb->insert('admin_users', ['username' => $_POST['username'], 'password' => password_hash($_POST['password'], PASSWORD_BCRYPT), 'userLevel' => $_POST['user_level'], 'firstName' => $_POST['first_name'], 'lastName' => $_POST['last_name'], 'emailAddress' => $_POST['email_address'], 'tel' => $_POST['tel'], 'departments' => serialize($_POST['type'])]);
	header('Location: view-users.php');
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
		<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
		<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
		<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add Learner</p>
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
                        <h2 class="text-themecolor w600">Add a New Learner</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="all-learners.php">View Learners</a></li>
                                <li class="breadcrumb-item active">Add New Learner</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title section_title">Learner Name and Contact Details</h4>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">Title</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                               	<select class="form-control" name="title" id="title">
													<option value="" selected>--- please select ---</option>
													<?php $titles = $scdb->get_results("SELECT * FROM titles ORDER BY ID ASC");
													foreach ($titles as $title){?>
													<option value="<?php echo $title->ID;?>"><?php echo $title->title;?></option>
													<?php } ?>
												</select>
												<script>
                                                $("#title").change(function() {
                                                    if ($(this).val() == 5) {
                                                        $("#other").removeClass('hidden');
                                                    } else {
                                                        $("#other").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
                                        </div>
										<div class="col-sm-6">
											<div id="other" class="hidden">
                                                <label for="other_title" class="col-sm-12 control-label">Your title</label>                                        
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <input type="text" name="other_title" class="form-control" id="other_title" value="<?php echo $user['other_title'];?>" placeholder="what is your title?">
                                                </div>
											</div>
                                        </div>
                                    </div>
									
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">First Name*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="first_name" class="form-control" id="first_name" value="<?php echo $user['firstName'];?>" placeholder="First Name" required>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="last_name" class="col-sm-12 control-label">Last Name*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="last_name" class="form-control" id="last_name" value="<?php echo $user['lastName'];?>" placeholder="Last Name" required>
                                            </div>
                                        </div>
                                    </div>									

                                    <div class="form-group row mt-5">
										<div class="col-sm-6">
                                        	<label for="home_tel" class="col-sm-12 control-label">Home Tel</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
                                                <input type="tel" name="home_tel" class="form-control" id="home_tel" value="<?php echo $user['home_tel'];?>" placeholder="Home telephone number">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="tel" class="col-sm-12 control-label">Mobile</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-phone"></i></span></div>
                                                <input type="text" name="mobile" class="form-control" id="tel" value="<?php echo $user['mobile'];?>" placeholder="Telephone Number">
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="email_address" class="col-sm-12 control-label">Email</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
                                                <input type="email" name="email_address" class="form-control" id="Email Address" value="<?php echo $user['emailAddress'];?>" placeholder="Email Address">
                                            </div>
                                        </div>
										<div class="col-sm-6">
											<div class="col-sm-12 p-0">
                                                <label for="userlevel" class="col-sm-12 control-label">Email Type</label>                                        
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <select class="form-control" name="em_type" id="em_type">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $em_types = $scdb->get_results("SELECT * FROM learner_email_types ORDER BY ID ASC");
                                                        foreach ($em_types as $type){?>
                                                        <option value="<?php echo $type->ID;?>"><?php echo $type->type;?></option>
                                                        <?php } ?>
                                                    </select>
                                                    <script>
                                                    $("#em_type").change(function() {
                                                        if ($(this).val() == 4) {
                                                            $("#em_other").removeClass('hidden');
                                                        } else {
                                                            $("#em_other").addClass('hidden');
                                                        }  
                                                    });
                                                    </script>
                                                </div>
											</div>
											<div class="col-sm-12 p-0">
                                                <div id="em_other" class="mt-4 hidden">
                                                    <label for="email_address" class="col-sm-12 control-label">Email Type</label>                                     
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
                                                        <input type="text" name="email_type" class="form-control" value="<?php echo $user['email_type'];?>" placeholder="Type of email address">
                                                    </div>
                                                </div>
											</div>
                                        </div>										
                                    </div>
									
									<div class="form-group row mt-5">
										<div class="col-sm-6">
                                        	<label for="userlevel" class="col-sm-12 control-label">Gender</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
												<select class="form-control" name="gender">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_sex ORDER BY code ASC");
                                                    foreach ($statuses as $stat){?>
                                                    <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="dob" class="col-sm-12 control-label">Date of Birth</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-calendar"></i></span></div>
                                                <input type="date" name="dob" class="form-control" id="Date or Birth" value="<?php echo $user['dob'];?>">
                                            </div>
                                        </div>
                                    </div>	
									
									<div class="form-group row mt-5">
										<div class="col-sm-6">
                                        	<label for="ni" class="col-sm-12 control-label">Unique Learner Number</label>                                
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
                                                <input type="text" name="uln" class="form-control" id="uln" value="<?php echo $user['uln'];?>" placeholder="123456789">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="ni" class="col-sm-12 control-label">National Insurance Number</label>                                
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
                                                <input type="text" name="ni" class="form-control" id="ni" value="<?php echo $user['ni'];?>" placeholder="AB123456C">
                                            </div>
                                        </div>
                                    </div>
								</div>
							</div>
							
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Address Details</h4>
								
                                    <div class="form-group mt-4">
                                        <label for="tel" class="control-label"><strong>Address Search</strong></label>
										<p>Please type in your current address or current postcode in the field below to find your address details.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                            <input type="text" class="form-control" id="txtAddressSearchSeparateField" class="finder-field" onfocus="hideHintSeparateField();" onblur="showHintSeparateField()" autocomplete="off" placeholder="Search Address Here...">
                                        </div>
                                    </div>
									
                                    <div class="form-group row">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 1</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address1" value="<?php echo $user['address1'];?>" id="txtLine1SeparateField" placeholder="Address Line 1" required>
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2" value="<?php echo $user['address2'];?>" id="txtTownSeparateField" placeholder="Address Line 2">
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 3</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address3" value="<?php echo $user['address3'];?>" id="txtCountySeparateField" placeholder="Address Line 3">
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode" value="<?php echo $user['postcode'];?>" id="txtPostcodeSeparateField" placeholder="Postcode" required>
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">How long have you been at your current address?</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="add_length" id="add_length">
													<option value="" selected>--- please select ---</option>
													<option value="1">Less than 3 Years</option>
													<option value="2">3 Years Plus</option>
												</select>
												<script>
                                                $("#add_length").change(function() {
                                                    if ($(this).val() == 1) {
                                                        $("#add2").removeClass('hidden');
                                                    } else {
                                                        $("#add2").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
								
									<div id="add2" class="hidden mt-4">
                                        <h4 class="card-title section_title">Previous Address Details</h4>

                                        <div class="form-group mt-4">
                                            <label for="tel" class="control-label"><strong>Address Search</strong></label>
                                            <p>Please type in your current address or current postcode in the field below to find your address details.</p>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" id="txtAddressSearchSeparateField_2" class="finder-field" onfocus="hideHintSeparateField();" onblur="showHintSeparateField()" autocomplete="off" placeholder="Search Address Here...">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-sm-6">
                                                <label for="tel" class="control-label">Address Line 1</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <input type="text" class="form-control" name="address1_2" value="<?php echo $user['address1_2'];?>" id="txtLine1SeparateField_2" placeholder="Address Line 1" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 2</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <input type="text" class="form-control" name="address2_2" value="<?php echo $user['address2_2'];?>" id="txtTownSeparateField_2" placeholder="Address Line 2">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-6">
                                                <label for="tel" class="control-label">Address Line 3</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <input type="text" class="form-control" name="address3_2" value="<?php echo $user['address3_2'];?>" id="txtCountySeparateField_2" placeholder="Address Line 3">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                            <label for="tel" class="control-label">Postcode *</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <input type="text" class="form-control" name="postcode_2" value="<?php echo $user['postcode_2'];?>" id="txtPostcodeSeparateField_2" placeholder="Postcode" required>
                                                </div>
                                            </div>
                                        </div>	
									</div>
								</div>
							</div>
							
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Residency Eligibility</h4>
									<p>Individuals will be eligible for Adult Education Budget (AEB) funding if the learning is taking place in England, and they fulfil the residency requirements set out in one or more of the following categories</p>
									
									<p><strong>EEA</strong> - European Economic Area</p>
									
									<div class="form-group row">
										<div class="col-sm-12">
                                            <label for="tel" class="control-label">Choose relevant residency status</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="res_status" id="res_status">
													<option value="" selected>--- please select ---</option>
													<option value="2.1">UK Nationals</option>
													<option value="2.2">UK Nationals in the EEA</option>
													<option value="2.3">EEA Nationals in the UK</option>
													<option value="2.4">Other Non-UK Nationals</option>
													<option value="2.5">A Non-UK National who is also a Non-EEA National</option>
													<option value="2.6">An Irish National who is not also a UK National</option>
													<option value="2.7">Family Memebers of UK and EEA Nationals</option>
													<option value="2.8">Other Residency Eligibility</option>
												</select>
												<script>
                                                $("#res_status").change(function() {
                                                    if ($(this).val() == 2.1) { $("#s2_1").removeClass('hidden'); } else { $("#s2_1").addClass('hidden'); }
													if ($(this).val() == 2.2) { $("#s2_2").removeClass('hidden'); } else { $("#s2_2").addClass('hidden'); }
													if ($(this).val() == 2.3) { $("#s2_3").removeClass('hidden'); } else { $("#s2_3").addClass('hidden'); }
													if ($(this).val() == 2.4) { $("#s2_4").removeClass('hidden'); } else { $("#s2_4").addClass('hidden'); }
													if ($(this).val() == 2.5) { $("#s2_5").removeClass('hidden'); } else { $("#s2_5").addClass('hidden'); }
													if ($(this).val() == 2.6) { $("#s2_6").removeClass('hidden'); } else { $("#s2_6").addClass('hidden'); }
													if ($(this).val() == 2.7) { $("#s2_7").removeClass('hidden'); } else { $("#s2_7").addClass('hidden'); }
													if ($(this).val() == 2.8) { $("#s2_8").removeClass('hidden'); } else { $("#s2_8").addClass('hidden'); }
                                                });
                                                </script>
                                            </div>
										</div>
                                    </div>
									
									<div id="s2_1" class="hidden mt-4">
										<div class="form-group row">
                                            <div class="col-sm-12">
                                            	<h4 class="mt-4"><strong>UK Nationals</strong></h4>
												<label class="mt-3">Are you a UK national or other person with a right of abode in the UK?</label>
												<div classs="row col-sm-12 col-md-6mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
												
												<label class="mt-3">Have you been ordinarily resident in the UK for at least the previous 3 years?</label>
												<div classs="row col-sm-12 col-md-6 mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
											</div>
										</div>										
									</div>
									
									<div id="s2_2" class="hidden mt-4">
										<div class="form-group row">
                                            <div class="col-sm-12">
                                            	<h4><strong>UK Nationals in the EEA</strong></h4>
												<label class="mt-3">Are you a UK national?</label>
												<div classs="row col-sm-12 col-md-6mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
												
												<label class="mt-3">Were you living in the EEA on or before 31 December 2020?</label>
												<div classs="row col-sm-12 col-md-6 mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
												<label class="mt-3">Have you lived in the EEA only, or the EEA and UK only, for at least the previous 3 years on the first day of learning?</label>
												<div classs="row col-sm-12 col-md-6mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
												
												<label class="mt-3">Have you lived continuously in the EEA only, and/or the EEA and the UK only, between 31 December 2020 and the start of the course?</label>
												<div classs="row col-sm-12 col-md-6 mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
											</div>
										</div>										
									</div>
									
									<div id="s2_3" class="hidden mt-4">
										<div class="form-group row">
                                            <div class="col-sm-12">
                                            	<h4><strong>EEA Nationals in the UK</strong></h4>
												<label class="mt-3">Not including Irish nationals, have you obtained either pre-settled or settled status under the EU Settlement Scheme?</label>
												<div classs="row col-sm-12 col-md-6mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
												
												<label class="mt-3">Have you lived continuously in the EEA, Gibraltar or UK for at least the previous 3 years on the first day of learning?</label>
												<div classs="row col-sm-12 col-md-6 mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
											</div>
										</div>										
									</div>
									
									<div id="s2_4" class="hidden mt-4">
										<div class="form-group row">
                                            <div class="col-sm-12">
                                            	<h4><strong>Other Non-UK Nationals</strong></h4>
												<label class="mt-3">Do you have permission granted by the UK government to live in the UK and such permission is not for educational purposes only?</label>
												<div classs="row col-sm-12 col-md-6mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
												
												<label class="mt-3">Have you been ordinarily resident in the UK for at least the previous 3 years on the first day of learning?</label>
												<div classs="row col-sm-12 col-md-6 mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
											</div>
										</div>										
									</div>
									
									<div id="s2_5" class="hidden mt-4">
										<div class="form-group row">
                                            <div class="col-sm-12">
                                            	<h4><strong>A Non-UK National who is also a Non-EEA National</strong></h4>
												<label class="mt-3">Have you obtained pre-settled or settled status under the EU Settlement Scheme?</label>
												<div classs="row col-sm-12 col-md-6mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
												
												<label class="mt-3">Have you been ordinarily resident in the UK for at least the previous 3 years on the first day of learning?</label>
												<div classs="row col-sm-12 col-md-6 mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
											</div>
										</div>										
									</div>
									
									<div id="s2_6" class="hidden mt-4">
										<div class="form-group row">
                                            <div class="col-sm-12">
                                            	<h4><strong>An Irish National who is not also a UK National</strong></h4>
												<label class="mt-3">Have you been ordinarily resident in the UK and/or Ireland for at least the previous 3 years on the first day of learning?</label>
												<div classs="row col-sm-12 col-md-6mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
											</div>
										</div>										
									</div>
									
									<div id="s2_7" class="hidden mt-4">
										<div class="form-group row">
                                            <div class="col-sm-12">
                                            	<h4><strong>Family Memebers of UK and EEA Nationals</strong></h4>
												<label class="mt-3">Where required to do so, have you obtained pre-settled or settled status under the EU Settlement Scheme?</label>
												<div classs="row col-sm-12 col-md-6mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
												
												<label class="mt-3">Have they been ordinarily resident in the UK and/or EEA for at least the previous 3 years on the first day of learning?</label>
												<div classs="row col-sm-12 col-md-6 mt-3">
													<input type="checkbox" class="jp-tick" value="Y"> <span class="control-label">Yes</span><input type="checkbox" class="jp-tick ml-5" value="N"> <span class="control-label">No</span>
												</div>
											</div>
										</div>										
									</div>

									<div id="s2_8" class="hidden mt-4">
										<div class="form-group row">
                                            <div class="col-sm-12">
                                            	<h4><strong>Other Residency Eligibility</strong></h4>
												
											</div>
										</div>										
									</div>									
									
								</div>
							</div>
							
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Identification</h4>
									<p class="mt-4">I confirm that the identification and/or evidence below has been checked, and that the above Applicant is eligible for the intended programme of learning.</p>
									<p>Please note that evidence to confirm benefit status &amp; address, must be dated within 3 months of intended programme start date.</p>
									
									<div class="form-group row mt-4">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Proof of Benefit</label>
                                            <div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
												<label class="form-label mt-2">Document Type</label>
                                               	<div class="input-group">													
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <select class="form-control" name="type">
                                                        <option value="" selected>--- please select ---</option>
														<option value="">Benefit Statement</option>
                                                        <option value="">Bank Statement</option>
														<option value="">Job Centre Letter</option>
														<option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Proof of Address</label>
											<div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
												<label class="form-label mt-2">Document Type</label>
                                               	<div class="input-group">													
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <select class="form-control" name="type">
                                                        <option value="" selected>--- please select ---</option>
														<option value="">Driving License</option>
                                                        <option value="">Utility Bill</option>
                                                        <option value="">Bank Statement</option>
														<option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row mt-5">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Right to Live in UK</label>
                                            <div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
												<label class="form-label mt-2">Document Type</label>
                                               	<div class="input-group">													
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <select class="form-control" name="type">
                                                        <option value="" selected>--- please select ---</option>
														<option value="">Council Tax Bill</option>
                                                        <option value="">Bank Statement</option>
														<option value="">Passport</option>
														<option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Photographic ID</label>
											<div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
												<label class="form-label mt-2">Document Type</label>
                                               	<div class="input-group">													
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <select class="form-control" name="type">
                                                        <option value="" selected>--- please select ---</option>
														<option value="">Driving License</option>
                                                        <option value="">Passport</option>
                                                        <option value="">Identity Card</option>
														<option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row mt-5">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Proof of Age</label>
                                            <div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
												<label class="form-label mt-2">Document Type</label>
                                               	<div class="input-group">													
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <select class="form-control" name="type">
                                                        <option value="" selected>--- please select ---</option>
														<option value="">Driving License</option>
                                                        <option value="">Passport</option>
                                                        <option value="">Identity Card</option>
														<option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Right to Work in UK</label>
											<div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
												<label class="form-label mt-2">Document Type</label>
                                               	<div class="input-group">													
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <select class="form-control" name="type">
                                                        <option value="" selected>--- please select ---</option>
														<option value="">Driving License</option>
                                                        <option value="">Passport</option>
                                                        <option value="">Utility Bill</option>
                                                        <option value="">Bank Statement</option>
														<option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row mt-4">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">I confirm that the following picture is a true likeness.</label>
                                            <div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
                                            </div>
											
											<div class="form-group row mt-2">	
                                                <div class="col-sm-1 text-right">
                                                    <input type="checkbox" class="jp-tick" value="Y" name="uc_single">
                                                </div>
                                                <div class="col-sm-11">
                                                    <label>confirmed on behalf of VSS.</label>
                                                </div>
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
									
								</div>
							</div>
							
							
							
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Emergency Contact Details</h4>
									<p class="mt-4"><label>Please provide the contact details of one person we may contact on your behalf in an emergency.<</label>/p>
									<div class="form-group row mt-3">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">First Name*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_first_name" class="form-control" id="ec_first_name" value="<?php echo $user['ec_firstName'];?>" placeholder="First Name" required>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="last_name" class="col-sm-12 control-label">Last Name*</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Last Name" required>
                                            </div>
                                        </div>
                                    </div>
								
                                    <div class="form-group mt-4">
                                        <label for="tel" class="control-label"><strong>Address Search</strong></label>
                                        <p>Please type in your current address or current postcode in the field below to find your address details.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                            <input type="text" class="form-control" id="txtAddressSearchSeparateField_3" class="finder-field" onfocus="hideHintSeparateField();" onblur="showHintSeparateField()" autocomplete="off" placeholder="Search Address Here...">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 1</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address1_3" value="<?php echo $user['address1_3'];?>" id="txtLine1SeparateField_3" placeholder="Address Line 1" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                        <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2_3" value="<?php echo $user['address2_3'];?>" id="txtTownSeparateField_3" placeholder="Address Line 2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 3</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address3_3" value="<?php echo $user['address3_3'];?>" id="txtCountySeparateField_3" placeholder="Address Line 3">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                        <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode_3" value="<?php echo $user['postcode_3'];?>" id="txtPostcodeSeparateField_3" placeholder="Postcode" required>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="email_address" class="col-sm-12 control-label">Contact Tel</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
                                                <input type="tel" name="ec_tel" class="form-control" id="ec_tel" value="<?php echo $user['ec_tel'];?>" placeholder="Contact Tel">
                                            </div>
                                        </div>
										<div class="col-sm-6">
											<div class="col-sm-12 p-0">
                                                <label for="userlevel" class="col-sm-12 control-label">Relationship to you</label>                                        
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <select class="form-control" name="ec_status" id="ec_status">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $ec_statuses = $scdb->get_results("SELECT * FROM relationship_statuses ORDER BY ID ASC");
                                                        foreach ($ec_statuses as $ec_status){?>
                                                        <option value="<?php echo $ec_status->ID;?>"><?php echo $ec_status->status;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
											</div>
											<div class="col-sm-12 p-0">
                                                <div id="em_other" class="mt-4 hidden">
                                                    <label for="email_address" class="col-sm-12 control-label">Email Type</label>                                     
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
                                                        <input type="text" name="email_type" class="form-control" value="<?php echo $user['email_type'];?>" placeholder="Type of email address">
                                                    </div>
                                                </div>
											</div>
                                        </div>										
                                    </div>
									
								</div>
							</div>
							
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Other Training Courses</h4>
									<p class="mt-4"><label>Are you currently enrolled on a training course / working towards a qualification?</label></p>
									<div class="form-group row">
										<div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="other_tc" id="other_tc">
													<option value="" selected>--- please select ---</option>
													<option value="Y">Yes</option>
													<option value="N">No</option>
												</select>
												<script>
                                                $("#other_tc").change(function() {
                                                    if ($(this).val() == 'Y') {
                                                        $("#tc_deets").removeClass('hidden');
                                                    } else {
                                                        $("#tc_deets").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
									
									<div class="form-group row">
                                    	<div class="col-sm-12">
                                        	<div id="tc_deets" class="hidden">
												<label for="email_address" class="col-sm-12 control-label">Please give details</label>                                     
                                                <div class="input-group">
                                                   <textarea name="other_tc_deets" class="form-control" rows="5" placeholder="please give details here..."></textarea>
                                                </div>
											</div>
                                        </div>
                                    </div>
								</div>
							</div>
								
								
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Criminal Convictions</h4>
									<p class="mt-4">At VSS we have a duty of care, particularly to young and/or vulnerable adults. In view of this, all applicants intending to undergo training programmes with VSS are required to declare any unspent criminal convictions.</p>
									<p>All information given will be treated as sensitive data under the General Data Protection Regulations.</p>
									<div class="form-group row mt-4">
										<label class="pl-2">Do you have any unspent criminal convictions (excluding fixed penalty driving offences)?</label>
										<div class="col-sm-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="cc" id="cc">
													<option value="" selected>--- please select ---</option>
													<option value="Y">Yes</option>
													<option value="N">No</option>
												</select>
												<script>
                                                $("#cc").change(function() {
                                                    if ($(this).val() == 'Y') {
                                                        $("#cc_yes").removeClass('hidden');
                                                    } else {
                                                        $("#cc_yes").addClass('hidden');
                                                    }  
                                                });
                                                </script>
                                            </div>
										</div>
									</div>
									<div class="form-group row mt-3 hidden" id="cc_yes">
										<label class="pl-2">Do you consent to your Regional Safeguarding Lead contacting your offender manager?</label>
                                    	<div class="col-sm-6">
											<div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="cc_consent" id="cc_consent">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="Y">Yes</option>
                                                    <option value="N">No</option>
                                                </select>
                                            </div>
										</div>
                                    </div>

								</div>
							</div>
								
								
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Employment Status</h4>
									<label class="pl-2 mt-4">What is your current employment status?</label>
									<div class="form-group row mt-2">	
										<div class="col-sm-6">											
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="emp_status" id="emp_status">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_EmpStat ORDER BY code ASC");
                                                    foreach ($statuses as $stat){?>
                                                    <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                    <?php } ?>
													<option value="11">11 - Economically Inactive</option>
													<option value="11">11 - Released on temporary licence, studying outside a prison environment, and not funded by the Ministry of Justice</option>
                                                </select>
												<script>
                                                $("#emp_status").change(function() {
                                                    if ($(this).val() == 10) {
                                                        $("#employed").removeClass('hidden');
                                                    } else {
                                                        $("#employed").addClass('hidden');
                                                    } 
													if ($(this).val() == 11 || $(this).val() == 12) {
                                                        $("#unemployed").removeClass('hidden');
                                                    } else {
                                                        $("#unemployed").addClass('hidden');
                                                    } 
                                                });
                                                </script>
                                            </div>
										</div>
										<div class="col-sm-6">
											<p>Jobless people who have not been looking for work within the last four weeks or who are unable to start work within the next two weeks are classed as economically inactive.</p>
										</div>
									</div>
								</div>
							</div>
								
							
							<div class="card hidden" id="unemployed">
                            	<div class="card-body">
									<h4 class="card-title section_title">Unemployed</h4>
									<label class="pl-2 mt-4">How long have you been unemployed for?</label>
									<div class="form-group row mt-2">	
										<div class="col-sm-6">											
											<div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="unemploy_length">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_LOU ORDER BY code ASC");
                                                    foreach ($statuses as $stat){?>
                                                    <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
										</div>
									</div>
									
									<div class="form-group row mt-2">	
										<div class="col-sm-6">		
											<label class="pl-2 mt-4">Are you claiming?</label>
											<div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="benefits" id="benefits">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_BSI ORDER BY code ASC");
                                                    foreach ($statuses as $stat){?>
                                                    <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                    <?php } ?>
                                                </select>
												<script>
                                                $("#benefits").change(function() {
                                                    if ($(this).val() == 4) {
                                                        $("#uc_type").removeClass('hidden');
                                                    } else {
                                                        $("#uc_type").addClass('hidden');
                                                    } 
													if ($(this).val() == 6) {
                                                        $("#ben_other").removeClass('hidden');
                                                    } else {
                                                        $("#ben_other").addClass('hidden');
                                                    } 
                                                });
                                                </script>
                                            </div>
										</div>
										<div class="col-sm-6">
											<div id="uc_type" class="hidden">
                                                <label class="pl-2 mt-4">What type of Universal Credit?</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <select class="form-control" name="uc_type" id="uctype">
                                                        <option value="" selected>--- please select ---</option>
                                                        <option value="Single">Single</option>
                                                        <option value="Joint">Joint</option>                                         
                                                    </select>
													<script>
                                                    $("#uctype").change(function() {
                                                        if ($(this).val() == 'Single') {
                                                            $("#uc_single").removeClass('hidden');
                                                        } else {
                                                            $("#uc_single").addClass('hidden');
                                                        } 
                                                        if ($(this).val() == 'Joint') {
                                                            $("#uc_joint").removeClass('hidden');
                                                        } else {
                                                            $("#uc_joint").addClass('hidden');
                                                        } 
                                                    });
                                                    </script>
                                                </div>
                                            </div>
											
											<div id="ben_other" class="hidden">
                                                <label class="pl-2 mt-4">What benefits are you receiving?</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <textarea name="ben_type" class="form-control" rows="4" placeholder="Type of benefit"></textarea>
                                                </div>
                                            </div>
										</div>
									</div>

									<div class="form-group row mt-2 hidden" id="uc_single">	
										<div class="col-sm-1 text-right">
											<input type="checkbox" class="jp-tick" value="Y" name="uc_single">
										</div>
										<div class="col-sm-11">
											<label>I confirm that I receive Universal Credit and am employed, but my take-home pay as recorded on my Universal Credit statement (disregarding Universal Credit payments and other benefits) is less than £345 a month.</label>
										</div>
									</div>
									
									<div class="form-group row mt-2 hidden" id="uc_joint">	
										<div class="col-sm-1 text-right">
											<input type="checkbox" class="jp-tick" value="Y" name="uc_single">
										</div>
										<div class="col-sm-11">
											<label>I confirm that I receive Universal Credit and am employed, but my take-home pay as recorded on my Universal Credit statement (disregarding Universal Credit payments and other benefits) is less than £552 a month.</label>
										</div>
									</div>
								</div>
							</div>
								
								
							<div class="card hidden" id="employed">
                            	<div class="card-body">
									<h4 class="card-title section_title">Employed</h4>
									<div class="form-group row mt-4">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">Company Name</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_first_name" class="form-control" id="ec_first_name" value="<?php echo $user['ec_firstName'];?>" placeholder="Company Name" required>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="last_name" class="col-sm-12 control-label">Job Title</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Job Title" required>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row mt-3">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">Managers Name</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_first_name" class="form-control" id="ec_first_name" value="<?php echo $user['ec_firstName'];?>" placeholder="Managers Name" required>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="last_name" class="col-sm-12 control-label">Managers Contact Tel</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="tel" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Contact Tel" required>
                                            </div>
                                        </div>
                                    </div>
									<hr>
                                    <div class="form-group mt-5">
                                        <label for="tel" class="control-label"><strong>Company Address Search</strong></label>
                                        <p>Please type in your ccompany address or company postcode in the field below to find your address details.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                            <input type="text" class="form-control" id="txtAddressSearchSeparateField_4" class="finder-field" onfocus="hideHintSeparateField();" onblur="showHintSeparateField()" autocomplete="off" placeholder="Search Address Here...">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 1</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address1_4" value="<?php echo $user['address1_4'];?>" id="txtLine1SeparateField_4" placeholder="Address Line 1" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                        <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2_4" value="<?php echo $user['address2_4'];?>" id="txtTownSeparateField_4" placeholder="Address Line 2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 3</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address3_4" value="<?php echo $user['address3_4'];?>" id="txtCountySeparateField_4" placeholder="Address Line 3">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                        <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode_4" value="<?php echo $user['postcode_4'];?>" id="txtPostcodeSeparateField_4" placeholder="Postcode" required>
                                            </div>
                                        </div>
                                    </div>
									<hr>
									<div class="form-group row mt-5">
										<div class="col-sm-6">
											<div class="col-sm-12 p-0">
                                                <label for="userlevel" class="col-sm-12 control-label">Length of Employment</label>                                        
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <select class="form-control" name="loe">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_LOE ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
											</div>
                                        </div>
										<div class="col-sm-6">
											<div class="col-sm-12 p-0">
                                                <label for="userlevel" class="col-sm-12 control-label">Hours worked per week</label>                                        
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <select class="form-control" name="hpw">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_EII ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
											</div>
                                        </div>										
                                    </div>
									<hr>
									<div class="form-group row mt-4">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">Progress into more sustainable employment</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select class="form-control" name="uc_type" id="uctype">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="Y">Yes</option>
                                                    <option value="N">No</option>                                         
                                                </select>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="last_name" class="col-sm-12 control-label">EDRS Number</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Office Use Only">
                                            </div>
                                        </div>
                                    </div>
									<hr>
									<div class="form-group row mt-4">
										<div class="col-sm-6">
                                            <label for="tel" class="control-label">Current annual salary</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="£">
                                            </div>
										</div>
                                    	<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Evidence of gross annual wages</label>
											<div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
												<label class="form-label mt-2">Document Type</label>
                                               	<div class="input-group">													
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <select class="form-control" name="type">
                                                        <option value="" selected>--- please select ---</option>
														<option value="">Employment Contract</option>
                                                        <option value="">Wage Slip</option>
                                                        <option value="">Bank Statement</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
								</div>
							</div>
								
							
								
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Prior Attainment</h4>
									
									<h4 class="mt-4">Maths and English</h4>
									<label class="mt-4 pl-2">School grade achieved in English Literature / Language (by year 11)?</label>
									<div class="form-group row mt-2">										
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">English Language</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
												<input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Grade">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="last_name" class="col-sm-12 control-label">English Literature</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Grade">
                                            </div>
                                        </div>
                                    </div>
									
									<label class="mt-2 pl-2">Grade achieved since leaving school in English Literature / Language?</label>
									<div class="form-group row mt-2">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">English Language</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
												<input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Grade">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="last_name" class="col-sm-12 control-label">English Literature</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Grade">
                                            </div>
                                        </div>
                                    </div>
									<label class="mt-2 pl-2">School grade achieved in Maths (by year 11)?</label>
									<div class="form-group row mt-2">
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">Maths</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
												<input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Grade">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
									
									<label class="mt-2 pl-2">Grade achieved since leaving school in Maths?</label>
									<div class="form-group row mt-2">									
										<div class="col-sm-6">
                                        	<label for="first_name" class="col-sm-12 control-label">Maths</label>                                        
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
												<input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $user['ec_lastName'];?>" placeholder="Grade">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
									
									
									<label class="mt-5">Please indicate your highest level of achievement prior to starting this programme</label>
									<div class="radio_choice mt-2">
										<div class="col-1 text-right">
											<input id="hla1" type="radio" name="hloa" value="No Prior Qualifications" class="jp-tick">
										</div> 
										<div class="col-11">
											<label for="hla1">No Prior Qualifications</label>
										</div>
									</div>
									<div class="radio_choice mt-2">
										<div class="col-1 text-right">
											<input id="hla2" type="radio" name="hloa" value="Entry level (QCF Award/Certificate at Entry Level, Certificate in Adult Literacy/Numeracy, ESOL at Entry Level)" class="jp-tick">
										</div> 
										<div class="col-11">
											<label for="hla2">Entry level <span class="small">(QCF Award/Certificate at Entry Level, Certificate in Adult Literacy/Numeracy, ESOL at Entry Level)</span></label> 
										</div>
									</div>
									<div class="radio_choice mt-2">
										<div class="col-1 text-right">
											<input id="hla3" type="radio" name="hloa" value="Level 1" class="jp-tick">
										</div> 
										<div class="col-11">
											<label for="hla3">Level 1 <span class="small">(5 or more GCSE/O Levels at grades D-G or fewer than 5 at grades A-C, GNVQ Foundation, NVQ Level 1)</span></label>
										</div>
									</div>
									<div class="radio_choice mt-2">
										<div class="col-1 text-right">
											<input id="hla4" type="radio" name="hloa" value="Level 2" class="jp-tick">
										</div> 
										<div class="col-11">
											<label for="hla4">Level 2 <span class="small">(5 or more GCSE/O Levels grades A*-C, 1 A Level, QCF Certificate Level 2, NVQ Level 2, GNVQ Intermediate)</span></label>
										</div>
									</div>
									<div class="radio_choice mt-2">
										<div class="col-1 text-right">
											<input id="hla5" type="radio" name="hloa" value="Level 3" class="jp-tick">
										</div> 
										<div class="col-11">
											<label for="hla5">Level 3 <span class="small">(A Levels – 2 or more advanced level passes, 4 or more AS Levels, GNVQ Advanced, NVQ Level 3, AVCE double award)</span></label>
										</div>
									</div>
									<div class="radio_choice mt-2">
										<div class="col-1 text-right">
											<input id="hla6" type="radio" name="hloa" value="Level 4" class="jp-tick">
										</div> 
										<div class="col-11">
											<label for="hla6">Level 4 and Above</label>
										</div>
									</div>
								</div>
							</div>
								
								
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Equal Opportunitites Monitoring</h4>
									<p class="mt-4">Here at %company name% we have equality, diversity and inclusion at the core of everything we do and work towards.</p><br>
									<p>We have high expectations from our staff and service users and work with various internal and external groups to consult and develop how we can improve and maintain our approach to equality and diversity.</p>
									<p>It is our aim to ensure nobody receives less favourable treatment because of their gender, sexual orientation, marital status, disability, age, creed, religion, colour, race, nationality or ethnic origin.</p>
									<p>In order to assist us to monitor the effectiveness of our Equal Opportunities Policy, please complete the questions below. If you decline to answer the questions it will not affect your entitlement to participate on our programmes.</p>
									
									<div class="form-group row mt-5">
										<div class="col-sm-6">
											<div class="col-sm-12 p-0">
                                                <label for="userlevel" class="col-sm-12 control-label">Select your ethnicity</label>                                        
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <select class="form-control" name="ethnicity">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ethnicity ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
											</div>
                                        </div>
										<div class="col-sm-6">
											&nbsp;
                                        </div>										
                                    </div>
								</div>
							</div>
								
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Access Restriction</h4>
									<p class="mt-4">Please detail anything that we should be aware of, that might affect how or when we deliver the training to you, that has not already been disclosed during your initial assessment. For example, do you have forthcoming holidays, absences or other commitments planned?</p>
									
									<div class="form-group row mt-5">
										<div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Things impacting on the delivery of your training.</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                               <textarea name="restrictions" class="form-control" placeholder="detail here..." rows="5"></textarea>
                                            </div>
                                        </div>										
                                    </div>
								</div>
							</div>
								
								
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Learners with Learning Difficulties, Disabilities (LLDD) and / or Health Concerns</h4>
									
									<div class="form-group row mt-4">
										<div class="col-sm-812">
                                            <label for="userlevel" class="col-sm-12 control-label">Any learning difficulties, disabilities and / or health concerns?</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select class="form-control" name="lldd" id="lldd">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LLDDHealthProb ORDER BY code ASC");
                                                    foreach ($statuses as $stat){?>
                                                    <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                    <?php } ?>
                                                </select>
												<script>
                                                $("#lldd").change(function() {
                                                    if ($(this).val() == 1) {
                                                        $("#has_lldd").removeClass('hidden');
                                                    } else {
                                                        $("#has_lldd").addClass('hidden');
                                                    } 
                                                });
                                                </script>
                                            </div>
                                        </div>	
									</div>
									<div id="has_lldd" class="hidden">
										<div class="form-group row mt-3">
                                            <div class="col-sm-12">
                                                <label for="userlevel" class="col-sm-12 control-label">Type of LDD and / or Health Problem Disclosed?</label> 
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <select class="form-control">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LDDCat ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
										
										<label class="mt-2">Do you have an active Education, Health and Care plan?</label>
										<div class="form-group row mt-3">
                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <select class="form-control" name="ehc" id="ehc">
                                                        <option value="" selected>--- please select ---</option>
                                                        <option value="Y">Yes</option>
														<option value="N">No</option>
                                                    </select>
													<script>
                                                    $("#ehc").change(function() {
                                                        if ($(this).val() == 'Y') {
                                                            $("#ehc_date").removeClass('hidden');
                                                        } else {
                                                            $("#ehc_date").addClass('hidden');
                                                        } 
                                                    });
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
										<div id="ehc_date" class="hidden">
											<label class="mt-2">Date of Expiry?</label>
                                            <div class="form-group row mt-3">
                                                <div class="col-sm-6">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
														<input type="date" name="ehc_expiry" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
										</div>
										
										<div class="form-group row mt-3">
											<h4>Additional Learning Support (ALS)</h4>
											<p>ALS is a support service which is available for you if you have disclosed learning difficulties, disabilities, or medical conditions. ALS at VSS is here to help you maximise your potential, and succeed on your programme of learning. Our team of dedicated learning support coaches are experienced and knowledgeable, and will carry out a confidential meeting with you to enable you to make the best of your time at VSS. We offer a wide range of support and aim to negotiate support with you before you start your programme, however learning support can be accessed at any time whilst learning with VSS.</p>
										</div>
										
										<div class="form-group row mt-2">	
                                            <div class="col-sm-1 text-right">
                                                <input type="checkbox" class="jp-tick" value="Y" name="uc_single">
                                            </div>
                                            <div class="col-sm-11">
                                                <label>I would like to accept the offer of a confidential meeting with a Learning Support Coach to discuss my needs.</label>
                                            </div>
                                        </div>

                                        <div class="form-group row mt-2">	
                                            <div class="col-sm-1 text-right">
                                                <input type="checkbox" class="jp-tick" value="Y" name="uc_single">
                                            </div>
                                            <div class="col-sm-11">
                                                <label>I don't want a confidential meeting with a Learning Support Coach at the moment, however I am aware that it is available should I require it in the future.</label>
                                            </div>
                                        </div>
										
										
										<h4 class="mt-3">Additional Pastoral Support</h4>
                                        <p class="mt-4">If you have disclosed a LDD and/or Health Concern, but have chosen not to accept Additional Learning Support at this time, please detail any Pastoral Support which would be helpful to you throughout your programme of learning. (This could include sitting at the front, wheelchair access, etc)</p>

                                        <div class="form-group row mt-5">
                                            <div class="col-sm-12">
                                                <label for="userlevel" class="col-sm-12 control-label">detail here.</label>  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                   <textarea name="restrictions" class="form-control" placeholder="detail here..." rows="5"></textarea>
                                                </div>
                                            </div>										
                                        </div>
									</div>
									
								</div>
							</div>

                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_user" disabled value="add_user" class="btn btn-info btn-lg waves-effect waves-light">Add Learner</button> <a href="view-users.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>To add a new learner to the system, fill in as much details as you can in the form to the left.</p>
								<p>You will be able to add more information at later date through the learner view tools.</p>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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
	<script src="dist/js/pca.js"></script>
	<script src="dist/js/pca_2.js"></script>
	<script src="dist/js/pca_3.js"></script>
	<script src="dist/js/pca_4.js"></script>
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script>
    $(function () {
        $('.dropify').dropify();

    });
</script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>