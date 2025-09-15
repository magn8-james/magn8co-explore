<?php 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php'; 

$criteriaKeys = 
[
    "noQuotes",
    "length",
    "uppercase",
    "lowercase",
    "number",
    "special",
    "obvious",
    "match"
];

function containsObviousPasswords($password) 
{
    $commonPasswords = ["password", "123456", "123456789", "qwerty", "abc123", "letmein", "monkey", "football", "iloveyou", "admin", "welcome", "123123", "solo", "whatever", "donald", "dragon", "sunshine"];
    foreach ($commonPasswords as $commonPassword) 
    {
        if (stripos($password, $commonPassword) !== false) 
        {
            return true;
        }
    }
    return false;
}

function validatePassword($password, $rawPassword, $confirm) 
{
    $criteria = 
    [
        "Must not contain invalid characters." => $password == $rawPassword,
        "Must be at least 12 characters long." => strlen($password) >= 12,
        "Must contain at least one uppercase letter." => preg_match('/[A-Z]/', $password),
        "Must contain at least one lowercase letter." => preg_match('/[a-z]/', $password),
        "Must contain at least one number." => preg_match('/[0-9]/', $password),
        "Must contain at least one special character." => preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password),
        "Must not contain obvious passwords." => !containsObviousPasswords($password),
        "Passwords must match." => $password == $confirm
    ];

    return $criteria;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $user = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $auid . "';");

    $password = isset($_POST['password']) ? addslashes($_POST['password']) : "";
    $confirm = isset($_POST['confirm']) ? addslashes($_POST['confirm']) : "";

    $criteria = validatePassword($password, $_POST['password'], $confirm);

    $allCriteriaMet = true;

    foreach ($criteria as $criterion => $result) 
    {
        if (!$result)
        {
            $allCriteriaMet = false;
        }
    }

    if ($allCriteriaMet) 
    {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $updated = $scdb->query("UPDATE admin_users SET resetPassword = '0', password = '" . $passwordHash . "' WHERE userID = '" . $auid . "';");
        header("Location: index.php");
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
            <p class="loader__label">Reset Password</p>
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
            <div class="login-box" style="width: 500px;">
                <div class="card-body">
                    <form class="form-horizontal form-material" id="loginform" method="post">
						<p class="text-center"><img src="assets/images/<?= img_prefix(); ?>-logo.png" alt=""></p>
                        <h3 class="text-center m-b-20">Reset Password</h3>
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
                                <input type="password" class="form-control" placeholder="New Password..." name="password" id="password" required>
							</div>
                        </div>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input type="password" class="form-control" placeholder="Confirm Password..." name="confirm" id="confirm" required>
							</div>
                        </div>
                        <div class="form-group text-center">
                            <div class="col-xs-12 p-b-20">
                                <button class="btn btn-block btn-lg btn-info btn-rounded submitButton" disabled type="submit">Reset Password</button>
                            </div>
                        </div>
                        <?php
                            $criteria = validatePassword("", "", "");
                            $i = 0;
                            foreach ($criteria as $name => $value) 
                            {
                        ?>
                                <div class="row align-items-center">
                                    <div class="col-1 d-flex justify-content-center"><i class="fas fa-lg fa-times criteriaIcon" data-criteria="<?= $criteriaKeys[$i]; ?>" style="color: #AA4444;"></i></div>
                                    <div class="col-11" style="color: var(--topbarColour); filter: invert(100%);"><?= $name; ?></div>
                                </div>
                        <?php
                                $i += 1;
                            }
                        ?>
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
        
        $(document).ready(function() 
        {
            $("#password").on("input", function() 
            {
                checkPassword();
            });

            $("#confirm").on("input", function() 
            {
                checkPassword();
            });

            function checkPassword ()
            {
                let password = $("#password").val();
                let confirm = $("#confirm").val();

                let commonPasswords = ["password", "123455", "123456", "123456789", "qwerty", "abc123", "letmein", "monkey", "football", "iloveyou", "admin", "welcome", "123123", "solo", "whatever", "donald", "dragon", "sunshine"];

                let commonFound = false;
                commonPasswords.forEach(phrase => 
                {
                    if (password.toLowerCase().includes(phrase))
                    {
                        commonFound = true;
                        return false;
                    }
                });

                let checks = 
                {
                    length: password.length >= 12,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /[0-9]/.test(password),
                    special: /[!@#$%^&*(),.?":{}|<>]/.test(password),
                    obvious: !commonFound,
                    match: password == confirm,
                    noQuotes: !/['"]/.test(password)
                };

                let valid = true;

                for (const [key, passed] of Object.entries(checks)) 
                {
                    let $icon = $(`.criteriaIcon[data-criteria="${key}"]`);
                    if (passed) 
                    {
                        $icon.removeClass("fa-times").addClass("fa-check").css("color", "#44AA44");
                    } 
                    else 
                    {
                        valid = false;
                        $icon.removeClass("fa-check").addClass("fa-times").css("color", "#AA4444");
                    }
                }

                $(".submitButton").attr("disabled", !valid);
            }
        });
    </script>

</body>
</html>