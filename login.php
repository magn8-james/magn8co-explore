<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
include 'send-mfa-email.php';

$form_image_path = 'assets/images/' . img_prefix() . '-logo.png';
$short_title = strtoupper(img_prefix());

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $user = $scdb->get_row("SELECT * FROM admin_users WHERE username = '" . $_POST['username'] . "';");
    if (is_object($user)) 
    {
        if ($user->active == 0)
        {
            $fail = True;
            $message = "Account Deactivated";
        }
        else 
        {
            if (password_verify($_POST['password'], $user->password)) 
            {
                global $session;
                $seg = $session->getSegment('SCAdmin/User');
                $seg->set('userID', $user->userID);
                $seg->set('userLevel', $user->userLevel);

                if (time() - $user->lastMFA >= 604800)
                {
                    $seg->set('mfa', "pending");
                    if ($user->selectMFA == 1)
                    {
                        header("Location: select-mfa.php");
                    }
                    else if ($user->authMethod == 1)
                    {
                        sendMFAEmail($user->userID, $user->firstName, $user->emailAddress);
                        header("Location: mfa.php");
                    }
                    else
                    {
                        header("Location: mfa.php");
                    }
                }
                else if ($user->resetPassword == 1)
                {
                    header("Location: login-reset-password.php");
                }
                else
                {
                    $seg->set('mfa', "complete");
                    $updated = $scdb->query("UPDATE admin_users SET lastLogin = '" . time() . "', loginAttempts = 0 WHERE userID = '" . $user->userID . "';");
                    header("Location: index.php");
                }
            } 
            else 
            {
                $fail = True;
                if (time() - $user->lastLoginAttempt >= 86400)
                {
                    $attempts = 1;
                }
                else
                {
                    $attempts = $user->loginAttempts + 1;
                }
                
                if ($attempts >= 3)
                {
                    $updated = $scdb->query("UPDATE admin_users SET loginAttempts = '0', lastLoginAttempt = '" . time() . "', active = 0 WHERE userID = '" . $user->userID . "';");
                    $message = "Incorrect Password. Your account has been locked, please contact a senior member of staff.";
                }
                else
                {
                    $updated = $scdb->query("UPDATE admin_users SET loginAttempts = '" . $attempts . "', lastLoginAttempt = '" . time() . "' WHERE userID = '" . $user->userID . "';");
                    $attemptsPlural = 3 - $attempts != 1 ? "s" : "";
                    $message = "Incorrect Password. " . (3 - $attempts) . " Attempt" . $attemptsPlural . " Remaining.";
                }
            }
        }
    } 
    else 
    {
        $fail = True;
        $message = "Incorrect Username";
    }
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/login-register-lock.css" rel="stylesheet">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<script>
    function setCSSVariables() {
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
                        <h3 class="text-center m-b-20">Sign In</h3>
                        <?php if ($fail) { ?>
                            <div class="form-errors">
                                <?php echo "<p style='font-size: 14px !important; color: var(--topbarColour); filter: invert(100%);'>$message</p>"; ?>
                            </div>
                        <?php } ?>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input class="form-control" type="text" required="" placeholder="Username" name="username">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="password" required="" placeholder="Password" name="password">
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
                                <button class="btn btn-block btn-lg btn-info btn-rounded" style="background-color:<?php echo header_colour() ?>;border-color:<?php echo header_colour() ?>;color:<?php echo text_colour(); ?>" type="submit">Log In</button>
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