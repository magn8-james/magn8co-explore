<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if(!$cus){
	header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-learning-style.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$ssa_values = [];

$styles = $scdb->get_results("SELECT * FROM assessment_learning_style WHERE assessmentID = $_SESSION[assessmentID]", ARRAY_A);
$style_values = array_column($styles, 'value', 'learningStyleID');

$ls_items = $scdb->get_results("SELECT * FROM learning_style_items", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $scdb->query("DELETE FROM assessment_learning_style WHERE assessmentID = $_SESSION[assessmentID]");

    $totals = [
        1 => 0,
        2 => 0,
        3 => 0,
        4 => 0
    ];

    foreach ($_POST['learning_style'] as $ls_id => $value) {
        $scdb->insert('assessment_learning_style', [
            'assessmentID' => $_SESSION['assessmentID'],
            'learningStyleID' => $ls_id,
            'value' => $value
        ]);

        $totals[$value]++;
    }

    $arr = array_values($totals);
    $max_value = max($arr);

    $max_keys = [];

    foreach ($totals as $key => $value) {
        if ($value == $max_value) {
            $max_keys[] = $key;
        }
    }

    $scdb->query("UPDATE assessments SET status = $step WHERE ID = $_SESSION[assessmentID] AND status < $step", ARRAY_A);
    header("Location: " . $next);
}
get_header_top();
get_header_end('assessment'); ?>
<?php
	$crumbs = array("Home=index.php", "View Learners=latest-learners.php", "View Learner=view-learner.php", "Onboarding");
	$buttons = array("Back To Learner=fa-user=view-learner.php");
	echo get_breadcrumbs("Onboarding Form", $crumbs, $buttons); 
?> 
<div class="row mt-2" id="assessment">
	<div class="assessment-nav">
		<?php include 'templates/partial/process.php'; ?>
	</div>
	<div class="col-12 col-md-6">
		<form class="form-horizontal" method="post">
			<div class="card">
				<div class="card-body">
					<h2 class="card-title"><?php echo $page->title ?></h2>
					<hr>
                    <div class="form-group">
                        <p>The VARK Learning Styles Model was developed by psychologists in the 1920s to classify the most common ways that people learn. According to the model, most of us prefer to learn in one of three ways: visual, auditory, or kinaesthetic (although, in practice, we generally "mix and match" these three styles).</p>
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') { ?>
                            <p class="mt-4">Based on your answers in the previous section, we have calculated:</p>

                            <?php
                            switch (count($max_keys)) {
                                case 4:
                                    $basic = "a combination of all four types of learner: ";
                                    break;
                                case 3:
                                    $basic = "a mix of three: ";
                                    break;
                                case 2:
                                    $basic = "a blend of two: ";
                                    break;
                                case 1:
                                    $basic = "predominantly a ";
                            }

                            $types = [
                                1 => 'Visual',
                                2 => 'Auditory',
                                3 => 'Read/Write',
                                4 => 'Kinaesthetic'
                            ];
                            $uTypes = [];
                            foreach ($max_keys as $key) {
                                $uTypes[] = $types[$key];
                            }
                            ?>

                            <h2 class="mt-4 bold text-lg">You are <?php echo $basic;
                                echo join(", ", $uTypes); ?> Learner</h2>

                            <?php if (in_array(1, $max_keys)) { ?>
                                <p class="mt-4">Someone with a Visual learning style has a preference for seen or observed things, including pictures, diagrams, demonstrations, displays, handouts, films, flipchart, etc. These people will use phrases such as ‘show me’, ‘let’s have a look at that’ and will be best able to perform a new task after reading the instructions or watching someone else do it first. These are the people who will work from lists and written directions and instructions.</p>
                            <?php } ?>

                            <?php if (in_array(2, $max_keys)) { ?>
                                <p class="mt-4">Someone with an Auditory learning style has a preference for the transfer of information through listening: to the spoken word, of self or others, of sounds and noises. These people will use phrases such as ‘tell me’, ‘let’s talk it over’ and will be best able to perform a new task after listening to instructions from an expert. These are the people who are happy being given spoken instructions over the telephone and can remember all the words to songs that they hear</p>
                            <?php } ?>

                            <?php if (in_array(3, $max_keys)) { ?>
                                <p class="mt-4">Read/Write learner does not have any content in the explanation doc.</p>
                            <?php } ?>

                            <?php if (in_array(4, $max_keys)) { ?>
                                <p class="mt-4">Someone with a kinaesthetic learning style has a preference for physical experience - touching, feeling, holding, doing, and practical hands-on experiences. These people will use phrases such as ‘let me try’, ‘how do you feel?’ and will be best able to perform a new task by going ahead and trying it out, learning as they go. These are the people who like to experiment, hands-on, and never look at the instructions first!</p>
                            <?php } ?>


                            <a href="assessment-learning-barriers.php" class="btn btn-md btn-auto bg-blue text-white block mt-4">Continue</a>
                        <?php } else { ?>
                            <form class="form-horizontal p-t-20" method="post">
                                <?php foreach ($ls_items as $item) { ?>
                                    <div class="col-6 mt-4">
                                        <label for="learnerTabs" class="col-sm-12 control-label"><strong><?php echo $item['question']; ?></strong></label>
                                    </div>
                                    <?php foreach (['visual', 'auditory', 'readWrite', 'kinaesthetic'] as $k => $str) { ?>
                                        <label class="row align-items-center mt-2">
                                            <div class="col-2 text-center">
                                                <input type="radio" name="learning_style[<?php echo $item['ID']; ?>]" value="<?php echo $k + 1; ?>" <?php echo $style_values[$item['ID']] == $k + 1 ? 'checked' : ''; ?> required>
                                            </div>
                                            <div class="col-9">
                                                <span class="control-label"><?php echo $item["{$str}Answer"]; ?></span>
                                            </div>
                                        </label>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
					<button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
				</form>
            <?php } ?>
		</div>
        <div class="assessment-detail">
            <h3>Information</h3>
            <p>Please select the most applicable option for each statement.</p>
        </div>
    </div>
</div>

<?php get_footer(); ?>
