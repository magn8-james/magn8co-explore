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
					<div class="col-8">
						<strong>Personal Skills Analysis</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<strong>Start or Programme</strong>
					</div>
					<div class="col-2 text-center ga_end">
						<strong>End of Programme</strong>
					</div>
				</div>
				<div class="row">
					<div class="col-12 ga_info text-center">
						Read the statements and score yourself against each comment with 1 being least least like you and 10 being most like you
					</div>
				</div>
				
				<div class="row align-items-center ga_question">
					<div class="col-8">
						<strong>Maths</strong> - I am confident with maths skills such as multiplication, fractions and percentages in everyday life.
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q1'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q1'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						<strong>English</strong> - I am confident I have strong undrstanding of English language and use of spelling, punctuation and grammar
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q2'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q2'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						<strong>IT</strong> - I am confident with my ability with using IT systems such as Microsoft Word, Excel and Outlook
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q3'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q3'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec1 = $start['q1'] + $start['q2'] + $start['q3'];
						echo $start_sec1;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec1 = $end['q1'] + $end['q2'] + $end['q3'];
						echo $end_sec1;
						?>
					</div>
				</div>
				<div class="row">
					<div class="col-12 ga_info text-center">
						Time Management
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I am always on time when I start something new
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q4'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q4'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I am always punctual and manage my time well
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q5'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q5'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I am reliable and turn up when I am needed
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q6'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q6'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec2 = $start['q4'] + $start['q5'] + $start['q6'];
						echo $start_sec2;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec2 = $end['q4'] + $end['q5'] + $end['q6'];
						echo $end_sec2;
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Confidence
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I always introduce myself to people that I do not know
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q7'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q7'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I feel comfortable talking to new people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q8'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q8'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I am willing to contribute to discussions and explore other points of view
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q9'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q9'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec3 = $start['q7'] + $start['q8'] + $start['q9'];
						echo $start_sec3;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec3 = $end['q7'] + $end['q8'] + $end['q9'];
						echo $end_sec3;
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Working with others
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I enjoy working with other people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q10'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q10'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I enjoy working with other people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q11'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q11'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I listen without interrupting others
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q12'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q12'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I ask others for help when I need it
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q13'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q13'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec4 = $start['q10'] + $start['q11'] + $start['q12'] + $start['q13'];
						echo $start_sec4;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec4 = $end['q10'] + $end['q11'] + $end['q12'] + $end['q13'];
						echo $end_sec4;
						?>
					</div>
				</div>
				<div class="row">
					<div class="col-12 ga_info text-center">
						Communication
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I communicate my feelings to other well
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q14'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q14'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I pass on simple instructions or messages to other people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q15'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q15'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I avoid swearing or using inappropriate language when talking to different people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q16'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q16'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I ask questions if I am unsure of what to do 
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q17'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q17'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec5 = $start['q14'] + $start['q15'] + $start['q16'] + $start['q17'];
						echo $start_sec5;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec5 = $end['q14'] + $end['q15'] + $end['q16'] + $end['q17'];
						echo $end_sec5;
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
					<div class="col-8">
						<strong>Personal Skills Analysis</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<strong>Start or Programme</strong>
					</div>
					<div class="col-2 text-center ga_end">
						<strong>End of Programme</strong>
					</div>
				</div>
				<div class="row">
					<div class="col-12 ga_info text-center">
						Presentation Skills
					</div>
				</div>
				
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I make a good impression on people I meet for the first time
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q18'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q18'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I understand and respect the importance of good personal hygiene
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q19'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q19'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I am aware of my body language and the impact it has on people
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q20'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q20'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec6 = $start['q18'] + $start['q19'] + $start['q20'];
						echo $start_sec6;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec6 = $end['q18'] + $end['q19'] + $end['q20'];
						echo $end_sec1;
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Motivation
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I am happy to try out new tasks
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q21'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q21'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I am able to cope when things do not go to plan
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q22'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q22'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I avoid distraction when carrying out a task
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q23'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q23'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I pull myself together quickly after a set back
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q24'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q24'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I set realistic goals for myself
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q25'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q25'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec7 = $start['q21'] + $start['q22'] + $start['q23'] + $start['q24'] + $start['q25'];
						echo $start_sec7;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec7 = $end['q21'] + $end['q22'] + $end['q23'] + $end['q24'] + $end['q25'];
						echo $end_sec7;
						?>
					</div>
				</div>
				
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Personal Skills
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I get on with other people 
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q26'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q26'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I behave in an appropriate manner in different situations
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q27'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q27'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I stay calm under pressure and have a can do attitude
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q28'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q28'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I take responsibility for my actions and behaviours
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q29'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q29'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec8 = $start['q26'] + $start['q27'] + $start['q28'] + $start['q29'];
						echo $start_sec8;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec8 = $end['q26'] + $end['q27'] + $end['q28'] + $end['q29'];
						echo $end_sec8;
						?>
					</div>
				</div>
				
				<div class="row">
					<div class="col-12 ga_info text-center">
						Values
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I respect other peoples cultures, beliefs and abilities
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q30'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q30'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I consider the affect of my attitude might have on others
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q31'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q31'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8">
						I act in an honest and inclusive manner
					</div>
					<div class="col-2 text-center ga_start">
						<?php echo $start['q32'];?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php echo $end['q32'];?>
					</div>
				</div>
				<div class="row align-items-center ga_question">
					<div class="col-8 text-right">
						<strong>Total</strong>
					</div>
					<div class="col-2 text-center ga_start">
						<?php 
						$start_sec9 = $start['q30'] + $start['q31'] + $start['q32'];
						echo $start_sec9;
						?>
					</div>
					<div class="col-2 text-center ga_end">
						<?php 
						$end_sec9 = $end['q30'] + $end['q31'] + $end['q32'];
						echo $end_sec9;
						?>
					</div>
				</div>
				
				<div class="row align-items-center ga_question" style="background:#e6ffec;">
					<div class="col-8 text-right">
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
						$end_tot = $end_sec1 + $end_sec2 + $end_sec3 + $end_sec4 + $end_sec5 + $end_sec6 + $end_sec7 + $end_sec8 + $end_sec9;
						echo $end_tot;
						?>
					</div>
				</div>
			</div>
		</div>
    </div>
</div>