<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
$image_path = '../assets/images/' . img_prefix() . '-logo-white.png';
?>

<script>
    function setCSSVariables() {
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


<header class="header">
    <nav class="navbar">

        <a class="navbar-brand">
            <img src='<?php echo $image_path ?>' class="header-logo" alt="homepage" style="height: 90px;" />
        </a>

        <div class="hamburger">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="../online/online-contact-details.php?id=<?php echo $id ?>" class="nav-link">Contact Details</a>
            </li>
            <hr>
            <li class="nav-item">
                <a href="../online/online-address.php?id=<?php echo $id ?>" class="nav-link">Address</a>
            </li>
            <hr>
            <li class="nav-item">
                <a href="../online/online-residence-eligibility.php?id=<?php echo $id ?>" class="nav-link">Residence Eligibility</a>
            </li>
            <hr>
            <li class="nav-item">
                <a href="../online/online-criminal-convictions.php?id=<?php echo $id ?>" class="nav-link">Criminal Convictions</a>
            </li>
            <hr>
            <li class="nav-item">
                <a href="../online/online-employment-details.php?id=<?php echo $id ?>" class="nav-link">Employment</a>
            </li>
            <hr>

            <li class="nav-item">
                <a href="../online/online-prior-attainments.php?id=<?php echo $id ?>" class="nav-link">Prior Attainments</a>
            </li>
            <hr>
            <li class="nav-item">
                <a href="../online/online-equal-opportunities.php?id=<?php echo $id ?>" class="nav-link">Equal Opportunities</a>
            </li>
            <hr>
            <li class="nav-item">
                <a href="../online/online-lldd-health-concerns.php?id=<?php echo $id ?>" class="nav-link">LLDD And Health Concerns</a>
            </li>
            <hr>
            <li class="nav-item">
                <a href="../online/online-declaration.php?id=<?php echo $id ?>" class="nav-link">Declaration</a>
            </li>
        </ul>
    </nav>
</header>

<script>
    $(document).ready(function() {

        function adjustHeaderLogo() {

            if ($(window).width() <= 575) {

                $('.header-logo').css({
                    'height': '60px',
                    'width': '150px'
                });
            } else {

                $('.header-logo').css({
                    'height': '90px',
                    'width': '225px'
                });
            }
        }



        //run on page load
        adjustHeaderLogo();

        // Run on window resize
        $(window).resize(function() {
            adjustHeaderLogo();
        });



    })
</script>