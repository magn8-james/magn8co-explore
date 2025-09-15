<div class="row mt-4">
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i> Learner Details</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=contact-details" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>				
				</div>
                
				<?php 
				$asc = $scdb->get_results("SELECT * FROM assessment_contacts WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				$title = getTitle($asc['titleID']);
				
				?>
				<h4 class="mt-3"><strong><?php echo $title['title']." ".$asc['firstName']." ".$asc['lastName'];?></strong></h4>
				
				<p class="mt-3 row_border">
					<i class="fas fa-phone mr-3"></i>  +<?php echo $asc['telephoneHome'];?><br>
					<i class="fas fa-mobile-alt mr-3"></i> +<?php echo $asc['telephoneMobile'];?><br>
					<i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $asc['emailAddress'];?>"><?php echo $asc['emailAddress'];?></a>
				</p>
				<p class="mt-3 row_border">
					<i class="fas fa-home"></i> <strong>Address</strong><br>
					<?php 
					$add = $scdb->get_results("SELECT * FROM assessment_addresses WHERE assessmentID = '".$aid."' AND previous = '0'", ARRAY_A)[0];
                    if($add['line_2'] != ''){ $add2 = ',<br>'.$add['line_2']; } else { $add2 = ''; }
                    if($add['line_3'] != ''){ $add3 = ',<br>'.$add['line_3']; } else { $add3 = ''; }
                    if($add['postcode'] != ''){ $postcode = ',<br>'.$add['postcode']; } else { $postcode = ''; }
                    echo $add['line_1'].$add2.$add3.$postcode;?>
				</p>
				

				<div class="row row_border mt-3">
					<div class="col-4"><strong>Gender: </strong></div>
					<div class="col-8"><?php echo $asc['gender'];?></div>
				</div>
				<div class="row row_border">
					<div class="col-4"><strong>DOB: </strong></div>
					<div class="col-8"><?php echo $asc['dob'] ? date('d-m-Y',strtotime($asc['dob'])) : '';?></div>
				</div>
				<div class="row row_border">
					<div class="col-4"><strong>LRN: </strong></div>
					<div class="col-8"><?php echo $asc['learnerNumber'];?></div>
				</div>
				<div class="row row_border">
					<div class="col-4"><strong>NI Number: </strong></div>
					<div class="col-8"><?php echo $asc['NINumber'];?></div>
				</div>
				<div class="row row_border">
					<div class="col-4"><strong>Internal Ref: </strong></div>
					<div class="col-8"><?php echo $asc['VSSReference'];?></div>
				</div>
			</div>
		</div>
		
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i> EOI Details</div></h4>				
				</div>
                
				
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Older than 19 on 31st Aug: </strong></div>
					<div class="col-4"><?php echo $cus['older19'];?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>UK Resident: </strong></div>
					<div class="col-4"> <?php echo $cus['ukRes'];?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Claiming Benefits: </strong></div>
					<div class="col-4"><?php echo $cus['benefits'];?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Employment Status:  </strong></div>
					<div class="col-4"><?php echo $cus['empStatus'];?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Unspent Criminal Convictions: </strong></div>
					<div class="col-4"><?php echo $cus['criminal'];?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Interested In: </strong></div>
					<div class="col-4"> <?php $iis = $scdb->get_results("SELECT * FROM programmes WHERE active = 1 ORDER BY programme ASC;", ARRAY_A);
                    $programmes = unserialize($cus['interestedIn']) ?: [];
                    foreach ($iis as $i => $ii) { 														
                        $show_ii = in_array($ii['ID'], $programmes) ? $ii['programme']."<br>" : '';
                        echo $show_ii;
                    } ?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Training Centre: </strong></div>
					<div class="col-4"><?php 
                $location = $scdb->get_results("SELECT * FROM locations WHERE ID = '".$cus['location']."'", ARRAY_A)[0];
                echo $location['location'];?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Date Added: </strong></div>
					<div class="col-4"><?php echo date('jS M Y',strtotime($cus['dateAdded']));?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Referral Email: </strong></div>
					<div class="col-4"><?php echo $cus['referralEmail'];?></div>
				</div>
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Referral Location: </strong></div>
					<div class="col-4"> <?php echo $cus['referralLocation'];?></div>
				</div>
				
				
			</div>
		</div>
		
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i>  Emergency Contacts</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=emergency-contact" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>				
				</div>

                <?php 
                $ecd = $scdb->get_results("SELECT * FROM assessment_emergency_contacts WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				if(!$ecd){ echo "<p class='mt-3'>No details supplied.</p>"; } else {
                ?>
                <h4 class="mt-3"><strong><?php echo $ecd['firstName']." ".$ecd['lastName'];?></strong></h4>

                <p class="mt-3">
                    <i class="fas fa-phone mr-3"></i>  +<?php echo $ecd['contactTel'];?>                    
                </p>
                <p class="mt-3">
                    <i class="fas fa-home"></i> <strong>Address</strong><br>
                    <?php                    
                    if($ecd['addressLine2'] != ''){ $add2 = ',<br>'.$ecd['addressLine2']; } else { $add2 = ''; }
                    if($ecd['addressLine3'] != ''){ $add3 = ',<br>'.$ecd['addressLine3']; } else { $add3 = ''; }
                    if($ecd['addressPostcode'] != ''){ $postcode = ',<br>'.$ecd['addressPostcode']; } else { $postcode = ''; }
                    echo $ecd['addressLine1'].$add2.$add3.$postcode;?>
                </p>
				<?php } ?>
			</div>
		</div>
		
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i>  Ethnicity</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=equal-opportunities" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>				
				</div>

                <?php 
				$asc = $scdb->get_results("SELECT * FROM assessment_contacts WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
                $eth = $scdb->get_results("SELECT * FROM ilr_ethnicity WHERE code = '".$asc['ethnicity']."'", ARRAY_A)[0];
				?>
                <p class="mt-3">
					<?php echo $eth['be_display'];?>				
				</p>					
			</div>
		</div>
    </div>
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Employment Status</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=employment" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>
                <?php 
				$et = $scdb->get_results("SELECT * FROM assessment_employment WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				$emt = $scdb->get_results("SELECT * FROM ilr_EmpStat WHERE code = '".$et['employmentCode']."'", ARRAY_A)[0];
				$ue = $scdb->get_results("SELECT * FROM assessment_unemployment WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				$uel = $scdb->get_results("SELECT * FROM ilr_ESMType_LOU WHERE code = '".$ue['unemploymentLength']."'", ARRAY_A)[0];
				$ben = $scdb->get_results("SELECT * FROM ilr_ESMType_BSI WHERE code = '".$ue['benefits']."'", ARRAY_A)[0];
				?>
				<p class="mt-3 row_border"><strong class="mr-3">Employment Status: </strong><br><?php echo $emt['be_display'];?></p>
				
				<?php if($et['employmentCode'] == 11 || $et['employmentCode'] == 12){?>
				
				<p class="mt-3"><strong class="mr-3">How long unemployed: </strong><br><?php echo $uel['be_display'];?></p>
				<p class="mt-3"><strong class="mr-3">Benefits Claimed: </strong><br><?php echo $ben['be_display'];?></p>
				<?php if($ue['benefits'] == 4){
				if($ue['usType'] == "'Singl" || $ue['usType'] == 'Single'){ $ut = 'Single'; } else { $ut = 'None Selected'; }
				?>
				<p class="mt-3"><strong class="mr-3">Type of Universal Credit: </strong><br> <?php echo $ut;?></p>
				<?php } } ?>
			</div>
		</div>
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Prior Attainment</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=prior-attainments" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>
				<?php 
				$pa = $scdb->get_results("SELECT * FROM assessment_prior_attainments WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				?>
				<div class="row row_border mt-3">
					<div class="col-9"><strong>English Language (School): </strong></div>
					<div class="col-3 text-right"><?php echo $pa['engLangSchool']?:'Not Entered';?></div>
				</div>
				<div class="row row_border">
					<div class="col-9"><strong>English Literature (School): </strong></div>
					<div class="col-3 text-right"><?php echo $pa['engLitSchool']?:'Not Entered';?></div>
				</div>
				<div class="row row_border">
					<div class="col-9"><strong>English Language (Post School): </strong></div>
					<div class="col-3 text-right"><?php echo $pa['engLangPlus']?:'Not Entered';?></div>
				</div>
				<div class="row row_border">
					<div class="col-9"><strong>English Literature (School): </strong></div>
					<div class="col-3 text-right"><?php echo $pa['engLitPlus']?:'Not Entered'?></div>
				</div>
				<div class="row row_border">
					<div class="col-9"><strong>Maths (School): </strong></div>
					<div class="col-3 text-right"><?php echo $pa['mathsSchool']?:'Not Entered';?></div>
				</div>
				<div class="row row_border">
					<div class="col-9"><strong>Maths (Post School): </strong></div>
					<div class="col-3 text-right"><?php echo $pa['mathsPlus']?:'Not Entered'?></div>
				</div>
				<div class="row row_border">
					<div class="col-6"><strong>Highest Qualification: </strong></div>
					<div class="col-6 text-right"><?php echo $pa['level']?:'Not Entered'?></div>
				</div>
			</div>
		</div>
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Other Courses</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=other-courses" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>
                <?php 
                $aoc = $scdb->get_results("SELECT * FROM assessment_other_courses WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				if(!$aoc){ echo "<p class='mt-3'>No details supplied.</p>"; } else {
                ?>				
                <p class="mt-3">
					<strong>Are you currently enrolled on a training course / working towards a qualification?</strong>					
				</p>
					<?php
					if($aoc['value']==0){
						echo "<p>No</p>";
					} else { 
						echo "<p>Yes</p><p>".$aoc['details']."</p>";
					}
					?>
				<?php } ?>
			</div>
		</div>
    </div>
    <div class="col-4">
        <div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Learner Health</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=lldd-health-concerns" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>
                <?php 
				$lldd = $scdb->get_results("SELECT * FROM assessment_lldd WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
                if(!$lldd || $lldd['LLDD'] == 9){ 
					echo "<p class='mt-3'>No information provided.</p>"; 
				} 
				elseif($lldd['LLDD'] == 2) { 
					echo "<p>2 - Learner does not consider himself or herself to have a learning difficulty and/or disability and/or health problem.</p>"; 
				}
				elseif($lldd['LLDD'] == 1){ 
					echo "<p>1 - Learner considers himself or herself to have a learning difficulty and/or disability and/or health problem.</p><p><strong>They have disclosed the following:</strong></p>"; 
				
					$ahps = $scdb->get_results("SELECT * FROM assessment_health_problems WHERE assessmentID = '".$aid."'");
					foreach($ahps as $ahp){
					
						$issue = $scdb->get_results("SELECT * FROM ilr_LDDCat WHERE code = '".$ahp->healthProbID."'", ARRAY_A)[0];
						echo $issue['be_display']."<br>";
					
					}
				
					echo "<p class='mt-3'><strong>Their primary health concern is:</strong></p>";
					$phc = $scdb->get_results("SELECT * FROM assessment_health_problems WHERE assessmentID = '".$aid."' AND isPrimary = '1'", ARRAY_A)[0];
					
					$pissue = $scdb->get_results("SELECT * FROM ilr_LDDCat WHERE code = '".$phc['healthProbID']."'", ARRAY_A)[0];
					echo $pissue['be_display']."<br>";	
					
					echo "<p class='mt-3'><strong>Have an active Education, Health and Care plan?</strong></p>";
					if($lldd['hasEHCPlan'] == 1){ echo "Yes, the expiry date is ".date('d/m/Y',strtotime($lldd['EHCPlanExpiryDate'])); }
					else { echo "No"; }
					
					echo "<p class='mt-3'><strong>Requested an Additional Learning Support (ALS) meeting?</strong></p>";
					if($lldd['ALSMeeting'] == 1){ echo "Yes"; } else { echo "No"; }
					
					echo "<p class='mt-3'><strong>Any helpful Pastoral Support</strong></p>";
					if($lldd['ASPDetail'] == ''){ echo "Nothing specified."; } else { echo $lldd['ASPDetail']; }
					
				}
					
                ?>	

			</div>
		</div>
		
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Household Situation</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=household-situation" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>
				<?php 
				$ahs = $scdb->get_results("SELECT * FROM assessment_housing_situation WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				$hs = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_HHS WHERE code = '".$ahs['situationID']."'", ARRAY_A)[0];
				?>
				<p class="mt-3"><strong class="mr-3">Household Situation: </strong><br><br><?php echo $hs['be_display'];?></p>
			</div>
		</div>
		
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Residence Eligibility</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=residence-eligibility" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>
                <?php 
                $are = $scdb->get_results("SELECT * FROM assessment_residence_eligibility WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				if(!$are){ echo "<p class='mt-3'>No details supplied.</p>"; } else {
                	$points = unserialize($are['residenceEligibilityPoints']);

					switch ($points['res_status']) {
						case 2.1:
							echo "UK National" . "<br>";
							echo "* Are you a UK national or other person with a right of abode in the UK? " . $points['2_1_right_of_abode'] . "<br>";
							echo "* Have you been ordinarily resident in the UK, British Overseas Territories, Channel Islands or Isle of Man for at least the previous 3 years? " . $points['2_1_prev_3_years'] . "<br>";
							break;
						case 2.2:
                            echo "UK nationals in the EEA and Switzerland" . "<br>";
							echo "* Are you a UK national? " . $points['2_2_uk_national'] . "<br>";
							echo "* Were you living in the EEA on or before 31 December 2020? " . $points['2_2_eea_prev'] . "<br>";
							echo "* Have you lived in the EEA, Switzerland, Gibraltar or the UK, for at least the previous 3 years on the first day of learning? " . $points['2_2_eea_only'] . "<br>";
							echo "* Have you lived continuously in the EEA only, and/or the EEA and the UK only, between 31 December 2020 and the start of the course? " . $points['2_2_eea_continuous'] . "<br>";
                            break;
						case 2.3:
                            echo "EEA and Switzerland nationals in the UK with EU Settlement Scheme" . "<br>";
                            echo "* Not including Irish nationals, have you obtained either pre-settled or settled status under the EU Settlement Scheme? " . $points['2_3_settled'] . "<br>";
                            echo "* Have you lived continuously in the EEA, Switzerland, Gibraltar or UK for at least the previous 3 years on the first day of learning? " . $points['2_3_continuous'] . "<br>";
                            break;
						case 2.4:
                            echo "Other non-UK nationals" . "<br>";
                            echo "* Do you have permission granted by the UK government to live in the UK and such permission is not for educational purposes only? " . $points['2_4_permission'] . "<br>";
                            echo "* Have you been ordinarily resident in the UK for at least the previous 3 years on the first day of learning? " . $points['2_4_resident'] . "<br>";
                            break;
						case 2.5:
                            echo "A non-UK national who is also a non-EEA national" . "<br>";
                            echo "* Have you obtained pre-settled or settled status under the EU Settlement Scheme? " . $points['2_5_settled'] . "<br>";
                            echo "* Have you been ordinarily resident in the UK for at least the previous 3 years on the first day of learning? " . $points['2_5_resident'] . "<br>";
                            break;
						case 2.6:
                            echo "An Irish national who is not also a UK national" . "<br>";
                            echo "*  Have you been ordinarily resident in the UK and/or Ireland for at least the previous 3 years on the first day of learning? " . $points['2_6_resident'] . "<br>";
                            break;
						case 2.7:
                            echo "Family members of UK and EEA nationals" . "<br>";
                            echo "* Where required to do so, have you obtained pre-settled or settled status under the EU Settlement Scheme? " . $points['2_7_settled'] . "<br>";
                            echo "* Have they been ordinarily resident in the UK and/or EEA for at least the previous 3 years on the first day of learning? " . $points['2_7_resident'] . "<br>";
                            break;
					}
				} ?>
			</div>
		</div>
		
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i>  Criminal Convictions</div></h4> <a href="init-assessment.php?aid=<?php echo $aid;?>&page=criminal-convictions" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>

                <?php 
				$cc = $scdb->get_results("SELECT * FROM assessment_convictions WHERE assessmentID = '".$aid."'", ARRAY_A)[0];?>
				<p class="mt-3"><strong>Have any unspent criminal convictions (excluding fixed penalty driving offences)?</strong></p>
				<?php
                if($cc['hasConvictions'] == 1){
					echo "Yes<p class='mt-3'><strong>Consent for Regional Safeguarding Lead contacting their offender manager?</strong></p>";
					if($cc['RSLConsent'] == 1){
						echo "Yes";
					} else {
						echo "No";
					}
				} else {
					echo "No";
				}
				?>

			</div>
		</div>
    </div>
</div>