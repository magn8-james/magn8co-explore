<?php 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php'; 

if($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $code = $scdb->get_row("SELECT authMethod, authCode, authSecretCode, authCodeGenerated, resetPassword FROM admin_users WHERE userID = '" . $auid . "';");
    $insertedCode = strtoupper(addslashes($_POST['code']));

    if ($code->authMethod == 1) // Email Auth
    {
        if($code->authCode === $insertedCode) 
        {
            if (time() - $code->authCodeGenerated <= 600)
            {
                global $session;
                $seg = $session->getSegment('SCAdmin/User');
                $seg->set('mfa', "complete");
                $updated = $scdb->query("UPDATE admin_users SET lastMFA = '" . time() . "', lastLogin = '" . time() . "', loginAttempts = 0 WHERE userID = '" . $auid . "';");
                if ($code->resetPassword == 1)
                {
                    header("Location: login-reset-password.php");
                }
                else
                {
                    header("Location: index.php");
                }
            }
            else
            {
                $fail = True;
                $message = "Authentication Code Expired";
            }
        } 
        else
        {
            $fail = True;
            $message = "Incorrect Authentication Code";
        }
    }
    else if ($code->authMethod == 2) // Google Authenticator Auth
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://www.authenticatorapi.com/Validate.aspx?Pin=" . addslashes($_POST['code']) .  "&SecretCode=" . $code->authSecretCode);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        $response = curl_exec($ch);

        if (curl_errno($ch)) 
        {
            echo 'cURL Error: ' . curl_error($ch);
            curl_close($ch);
            exit;
        }
        
        curl_close($ch);

        $isValid = filter_var(trim($response), FILTER_VALIDATE_BOOLEAN);

        if ($isValid)
        {
            global $session;
            $seg = $session->getSegment('SCAdmin/User');
            $seg->set('mfa', "complete");
            $updated = $scdb->query("UPDATE admin_users SET lastMFA = '" . time() . "', lastLogin = '" . time() . "', loginAttempts = 0 WHERE userID = '" . $auid . "';");
            if ($code->resetPassword == 1)
            {
                header("Location: login-reset-password.php");
            }
            else
            {
                header("Location: index.php");
            }
        }
        else
        {
            $fail = True;
            $message = "Incorrect Authentication Code";
        }
    }
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
     <link href="dist/css/pages/login-register-lock.css" rel="stylesheet">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
<body class="skin-default card-no-border">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">MFA</p>
        </div>
    </div>
    <script>
        function setCSSVariables() 
        {
            //NOTE USE THIS TO SET VARIABLES FOR ALL THEMED ELEMENTS IE BUTTONS, TEXT, SIDEBAR ETC
            var r = document.querySelector(':root');
            r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
            r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
            r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
            r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
            r.style.setProperty('--sectionColour', '<?php echo section_colour(); ?>');
        }
        setCSSVariables();
    </script>
    <section id="wrapper">
        <div class="login-register" style="background-image:url(assets/images/background/login-register.jpg);">
            <div class="login-box">
                <div class="card-body">
                    <form class="form-horizontal form-material" id="loginform" method="post">
						<p class="text-center"><img src="assets/images/<?= img_prefix(); ?>-logo.png" alt=""></p>
                        <h3 class="text-center m-b-20">Enter 6-digit Security Code</h3>
						<?php 
                            if($fail)
                            {
                        ?>
                                <div class="form-errors">
                                    <?php echo "<p style='font-size: 14px !important; color: var(--topbarColour); filter: invert(100%);'>$message</p>";?>
                                </div>
                        <?php 
                            }
                        ?>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input class="form-control" type="text" required placeholder="Code" name="code">
							</div>
                        </div>
                        <div class="form-group row">
                            <div class="col-12 d-flex justify-content-center">
                                <?php
                                    if ($code->authMethod == 1)
                                    {
                                ?>
                                        <a href="#" id="resend">Resend Authentication Code</a>
                                <?php
                                    }
                                    else
                                    {
                                ?>
                                        <span>Check your authentication app</span>
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                        <div class="form-group text-center">
                            <div class="col-xs-12 p-b-20">
                                <button class="btn btn-block btn-lg btn-info btn-rounded" type="submit">Log In</button>
                            </div>
                        </div>
                        <script>
                            $("#resend").click(function ()
                            {
                                $.ajax(
                                {
                                    url:"resend-auth-code.php",
                                    type:'post',
                                    data:
                                    {
                                        userID: <?php echo $auid; ?>
                                    },
                                    success:function(data)
                                    {
                                        $("#resend").text("Authentication Code Sent");
                                        $("#resend").removeAttr("href");
                                    }
                                });
                            });
                        </script>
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