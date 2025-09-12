<?php 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load-learner.php'; 

$form_image_path = '../assets/images/' . img_prefix() . '-logo.png';
$short_title = strtoupper(img_prefix());

if($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    global $cldb;
    if($_POST['password'] === $_POST['confirmPassword']) 
    {
        if ($_POST['password'] === addslashes($_POST['password'])) 
        {
            $newPassword = password_hash(addslashes($_POST['password']), PASSWORD_BCRYPT);
            $updated = $scdb->query("UPDATE learner_accounts SET
                learnerPassword = '" . $newPassword . "',
                resetPassword = '0'
                WHERE ID = '" . $user->ID . "';"
            );
            header("Location: index.php");
        } 
        else 
        {
            $fail = True;
            $message = "Invalid characters.";
        }    
    } 
    else 
    {
        $fail = True;
        $message = "Passwords do not match.";
    }
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/login-register-lock.css" rel="stylesheet">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
<script>
    function setCSSVariables() 
    {
        //NOTE USE THIS TO SET VARIABLES FOR ALL THEMED ELEMENTS IE BUTTONS, TEXT, SIDEBAR ETC
        var r = document.querySelector(':root');
        r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
        r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
        r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
        r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
    }
    setCSSVariables();
</script>
<body class="skin-default card-no-border">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label"><?php echo $short_title ?></p>
        </div>
    </div>
    <section id="wrapper">
        <div class="login-register" style="background-image:url(assets/images/background/login-register.jpg);">
            <div class="login-box">
                <div class="card-body">
                    <form class="form-horizontal form-material" id="loginform" method="post">
						<p class="text-center"><img src="<?php echo $form_image_path ?>" alt="<?php echo $short_title ?> Logo"></p>
                        <h3 class="text-center m-b-20">Reset Password</h3>
						<?php 
                            if($fail) 
                            {
                        ?>
                                <div class="form-errors">
                                    <?php echo "<p style='font-size: 14px !important;'>$message</p>";?>
                                </div>
                        <?php 
                            }
                        ?>
                        <div class="form-errors">
                            <p>You are required to reset your password before you can proceed. You will not be asked to do this again.</p>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                            <input class="form-control" type="password" required="" placeholder="Password" name="password">
							</div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="password" required="" placeholder="Confirm Password" name="confirmPassword">
							</div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <div class="d-flex no-block align-items-center">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="customCheck1">
                                        <label class="custom-control-label" for="customCheck1">Remember me</label>
                                    </div> 
                                    <div class="ml-auto">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-center">
                            <div class="col-xs-12 p-b-20">
                                <button class="btn btn-block btn-lg btn-info btn-rounded" style="background-color:<?php echo header_colour() ?>;border-color:<?php echo header_colour() ?>;color:<?php echo text_colour();?>" type="submit">Reset Password</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!--Custom JavaScript -->
    <script type="text/javascript">
        $(function() {
            $(".preloader").fadeOut();
        });
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        });
    </script>    
</body>
</html>