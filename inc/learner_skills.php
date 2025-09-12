<?php
$start = $scdb->get_results("SELECT * FROM learner_gap_analysis WHERE leadID = '".$cus['ID']."' AND testTime = 'Start'", ARRAY_A)[0];
$end = $scdb->get_results("SELECT * FROM learner_gap_analysis WHERE leadID = '".$cus['ID']."' AND testTime = 'End'", ARRAY_A)[0];
?>
<div class="row mt-4">
	<div class="col-12 text-right">
		<a href="gap-analysis-start.php">
			<button type="button" class="btn btn-md btn-info">Start Skills Analysis</button>
		</a>
		<a href="gap-analysis-end.php">
			<button type="button" class="btn btn-md btn-success ml-1">End Skills Analysis</button>
		</a>
	</div>
</div>
<div class="row mt-1">
    <div class="col-6">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Areas of Analysis</div></h4>				
				</div>
                
				<div class="row mt-4 align-items-center ga_question">
					<div class="col-6">
						<strong>Personal Skills Analysis</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<strong>Start of Programme</strong>
					</div>
					<div class="col-2 text-center ga_end">
						<strong>End of Programme</strong>
					</div>
					<div class="col-2 text-center ga_percentage">
						<strong>Percentage Increase</strong>
					</div>
				</div>
				<div class="row">
					<div class="col-12 ga_info text-center">
						Read the statements and score yourself against each comment with 1 being least least like you and 10 being most like you
					</div>
				</div>
				
				<div class="row align-items-center ga_question">
					<div class="col-6">
						<strong>Maths</strong> - I am confident with maths skills such as multiplication, fractions and percentages in everyday life.
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q1'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q1'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						<strong>English</strong> - I am confident I have a strong understanding of the English language and use of spelling, punctuation and grammar
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q2'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q2'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						<strong>IT</strong> - I am confident with my ability with using IT systems such as Microsoft Word, Excel and Outlook
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q3'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q3'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec1 = $start ? $start['q1'] + $start['q2'] + $start['q3'] : null;;
						echo $start_sec1;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec1 = $end ? $end['q1'] + $end['q2'] + $end['q3'] : null;
						echo $end_sec1;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						if($start_sec1 > 0 && $end_sec1 >0)
						{
							$percentage_sec1 = (($end_sec1 - $start_sec1) / $start_sec1) * 100;
							echo round($percentage_sec1, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
				<div class="row">
					<div class="col-12 ga_info text-center">
						Time Management
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I am always on time when I start something new
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q4'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q4'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I am always punctual and manage my time well
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q5'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q5'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I am reliable and turn up when I am needed
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q6'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q6'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec2 = $start ? $start['q4'] + $start['q5'] + $start['q6'] : null;
						echo $start_sec2;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						echo $end_sec2;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_sec2 = $end ? $end['q4'] + $end['q5'] + $end['q6'] : null;
						if($start_sec2 > 0 && $end_sec2 >0)
						{
							$percentage_sec2 = (($end_sec2 - $start_sec2) / $start_sec2) * 100;
							echo round($percentage_sec2, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Confidence
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I always introduce myself to people that I do not know
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q7'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q7'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I feel comfortable talking to new people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q8'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q8'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I am willing to contribute to discussions and explore other points of view
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q9'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q9'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec3 = $start ? $start['q7'] + $start['q8'] + $start['q9'] : null;
						echo $start_sec3;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						echo $end_sec3;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_sec3 = $end ? $end['q7'] + $end['q8'] + $end['q9'] : null;
						if($start_sec3 > 0 && $end_sec3 >0)
						{
							$percentage_sec3 = (($end_sec3 - $start_sec3) / $start_sec3) * 100;
							echo round($percentage_sec3, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Working with others
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I enjoy working with other people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q10'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q10'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I enjoy working with other people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q11'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q11'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I listen without interrupting others
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q12'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q12'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I ask others for help when I need it
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q13'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q13'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec4 = $start ? $start['q10'] + $start['q11'] + $start['q12'] + $start['q13'] : null;
						echo $start_sec4;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						echo $end_sec4;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_sec4 = $end ? $end['q10'] + $end['q11'] + $end['q12'] + $end['q13'] : null;
						if($start_sec4 > 0 && $end_sec4 >0)
						{
							$percentage_sec4 = (($end_sec4 - $start_sec4) / $start_sec4) * 100;
							echo round($percentage_sec4, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
				<div class="row">
					<div class="col-12 ga_info text-center">
						Communication
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I communicate my feelings to other well
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q14'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q14'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I pass on simple instructions or messages to other people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q15'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q15'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I avoid swearing or using inappropriate language when talking to different people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q16'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q16'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I ask questions if I am unsure of what to do 
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q17'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q17'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage">
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec5 = $start ? $start['q14'] + $start['q15'] + $start['q16'] + $start['q17'] : null;
						echo $start_sec5;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						echo $end_sec5;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_sec5 = $end ? $end['q14'] + $end['q15'] + $end['q16'] + $end['q17'] : null;
						if($start_sec5 > 0 && $end_sec5 >0)
						{
							$percentage_sec5 = (($end_sec5 - $start_sec5) / $start_sec5) * 100;
							echo round($percentage_sec5, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
			</div>
		</div>
    </div>

    <div class="col-6">
        <div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Areas of Analysis</div></h4>
				</div>
				
				<div class="row mt-4 align-items-center ga_question">
					<div class="col-6">
						<strong>Personal Skills Analysis</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<strong>Start of Programme</strong>
					</div>
					<div class="col-2 text-center ga_end">
						<strong>End of Programme</strong>
					</div>
					<div class="col-2 text-center ga_percentage">
						<strong>Percentage Increase</strong>
					</div>
				</div>
				<div class="row">
					<div class="col-12 ga_info text-center">
						Presentation Skills
					</div>
				</div>
				
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I make a good impression on people I meet for the first time
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q18'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q18'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I understand and respect the importance of good personal hygiene
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q19'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q19'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I am aware of my body language and the impact it has on people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q20'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q20'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec6 = $start ? $start['q18'] + $start['q19'] + $start['q20'] : null;
						echo $start_sec6;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						echo $end_sec6;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_sec6 = $end ? $end['q18'] + $end['q19'] + $end['q20'] : null;
						if($start_sec6 > 0 && $end_sec6 >0)
						{
							$percentage_sec6 = (($end_sec6 - $start_sec6) / $start_sec6) * 100;
							echo round($percentage_sec6, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Motivation
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I am happy to try out new tasks
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q21'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q21'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I am able to cope when things do not go to plan
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q22'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q22'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I avoid distraction when carrying out a task
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q23'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q23'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I pull myself together quickly after a set back
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q24'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q24'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I set realistic goals for myself
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q25'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q25'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec7 = $start ? $start['q21'] + $start['q22'] + $start['q23'] + $start['q24'] + $start['q25'] : null;
						echo $start_sec7;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						echo $end_sec7;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_sec7 = $end ? $end['q21'] + $end['q22'] + $end['q23'] + $end['q24'] + $end['q25'] : null;
						if($start_sec7 > 0 && $end_sec7 >0)
						{
							$percentage_sec7 = (($end_sec7 - $start_sec7) / $start_sec7) * 100;
							echo round($percentage_sec7, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Personal Skills
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I get on with other people 
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q26'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q26'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I behave in an appropriate manner in different situations
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q27'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q27'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I stay calm under pressure and have a can do attitude
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q28'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q28'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I take responsibility for my actions and behaviours
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q29'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q29'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec8 = $start ? $start['q26'] + $start['q27'] + $start['q28'] + $start['q29'] : null;
						echo $start_sec8;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						echo $end_sec8;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_sec8 = $end ? $end['q26'] + $end['q27'] + $end['q28'] + $end['q29'] : null;
						if($start_sec8 > 0 && $end_sec8 >0)
						{
							$percentage_sec8 = (($end_sec8 - $start_sec8) / $start_sec8) * 100;
							echo round($percentage_sec8, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Values
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I respect other peoples cultures, beliefs and abilities
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q30'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q30'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I consider the affect of my attitude might have on others
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q31'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q31'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6">
						I act in an honest and inclusive manner
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start ? $start['q32'] : null; ?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end ? $end['q32'] : null; ?>
					</div>
					<div class="col-2 text-center ga_percentage"></div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-6 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec9 = $start ? $start['q30'] + $start['q31'] + $start['q32'] : null;
						echo $start_sec9;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						echo $end_sec9;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_sec9 = $end ? $end['q30'] + $end['q31'] + $end['q32'] : null;
						if($start_sec9 > 0 && $end_sec9 >0)
						{
							$percentage_sec9 = (($end_sec9 - $start_sec9) / $start_sec9) * 100;
							echo round($percentage_sec9, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
				
				<div class="row align-items-center ga_question" style="background:#e6ffec;">
					<div class="col-6 text-right">
						<strong>Personal Skills Assessment - Total score</strong>
					</div>
					<div class="col-2 text-center ga_start" style="background:#e6ffec;">
						<?php 
						$start_tot = $start_sec1 + $start_sec2 + $start_sec3 + $start_sec4 + $start_sec5 + $start_sec6 + $start_sec7 + $start_sec8 + $start_sec9;
						echo $start_tot;
						?>
					</div>
					<div class="col-2 text-center ga_end" style="background:#e6ffec;">
						<?php 
						echo $end_tot;
						?>
					</div>
					<div class="col-2 text-center ga_percentage">
					<?php 
						$end_tot = $end_sec1 + $end_sec2 + $end_sec3 + $end_sec4 + $end_sec5 + $end_sec6 + $end_sec7 + $end_sec8 + $end_sec9;
						if($start_tot > 0 && $end_tot >0)
						{
							$total_percentage = (($end_tot - $start_tot) / $start_tot) * 100;
							echo round($total_percentage, 2) . "%"; 
						}else 
						{
							echo "0%";		
						};
						?>
					</div>
				</div>
			</div>
		</div>
    </div>
</div>