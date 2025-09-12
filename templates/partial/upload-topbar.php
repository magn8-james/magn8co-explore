<header class="topbar" style="background-color: #FFFFFF;">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">
                <img src="../assets/images/m8-logo.png" width="95%" alt="homepage" />
            </a>
        </div>
    </nav>
</header>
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