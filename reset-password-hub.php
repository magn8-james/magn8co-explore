<?php 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load-hub.php'; 

$seg = $session->getSegment('SCAdmin/User');
$muid = $seg->get('muid');

$form_image_path = 'assets/images/magn8-logo.png';
$short_title = strtoupper(img_prefix());

if($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    global $cldb;
    if (isset($muid))
    {
        if (!isset($_POST['password']) || !isset($_POST['passwordCopy']))
        {
            $fail = True;
            $message = "Empty Fields";
        }
        else
        {
            if ($_POST['password'] == $_POST['passwordCopy'])
            {
                $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
                $user = $scdb->query("UPDATE magn8_accounts SET password = '" . $password . "' WHERE ID = " . $muid . ";");
                header("Location: hub.php");
            }
            else 
            {
                $fail = True;
                $message = "Passwords do not match";
            }
        }
    }
    else 
    {
        $fail = True;
        $message = "You are not signed in";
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
        r.style.setProperty('--primaryColour', '#4EC4E0');
        r.style.setProperty('--secondaryColour', '#44A5BF');
        r.style.setProperty('--topbarColour', '#021327');
        r.style.setProperty('--textColour', '#FFFFFF');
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
						<?php if($fail) {?>
                        <div class="form-errors">
                            <?php echo "<p style='font-size: 14px !important; color: #FFAAAA'>$message</p>";?>
                        </div>
                        <?php }?>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input class="form-control" type="password" required="" placeholder="New Password..." name="password">
							</div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="password" required="" placeholder="Confirm New Password..." name="passwordCopy">
							</div>
                        </div>
                        <div class="form-group text-center">
                            <div class="col-xs-12 p-b-20">
                                <button class="btn btn-block btn-lg btn-info btn-rounded" type="submit">Reset Password</button>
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