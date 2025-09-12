<?php $aul = $_SESSION['aul'];?>
<header class="mobileTopbar">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">    
                <img src="assets/images/aim-logo.png" width="95%" alt="homepage" />
            </a>					
        </div>
        <div class="waves-effect waves-dark mr-3" id="mobileHamburger">
            <i class="fas fa-lg fa-bars"></i>
        </div>
        <div class="mobileBanner">
            <div>Navigation</div>
            <div class="waves-effect waves-dark mr-3" id="mobileClose">
                <i class="fas fa-lg fa-bars"></i>
            </div>
        </div>
        <div class="mobileNav">
            <ul id="mobileNavUl" class="mobileNavUl">
                <a href="index.php"><li><i class="fas fa-user"></i> &nbsp; Dashboard</li></a>
                <a href="view-conversations.php"><li><i class="fas fa-user"></i> &nbsp; Conversations</li></a>
                <a href="send-sms.php"><li><i class="fas fa-user"></i> &nbsp; Send SMS</li></a>
                <a href="send-sms-campaign.php"><li><i class="fas fa-user"></i> &nbsp; Send Campaign</li></a>
                <?php
                    if($aul == 1 || $aul == 3)
                    {
                ?>
                        <a href="view-users.php"><li><i class="fas fa-user"></i> &nbsp; All Users</li></a>
                        <a href="system-settings.php"><li><i class="fas fa-user"></i> &nbsp; System Settings</li></a>
                        <a href="support-new-ticket.php"><li><i class="fas fa-user"></i> &nbsp; Support</li></a>
                <?php
                    }
                ?>
            </ul>
        </div>
    </nav>
    <script>
        $("#mobileHamburger").click(function ()
        {
            $("#mobileNavUl").addClass("showing");
            $(".mobileBanner").addClass("showingBanner");
            $(".mobileNav").addClass("showingNav");
        });
        $("#mobileClose").click(function ()
        {
            $("#mobileNavUl").removeClass("showing");
            $(".mobileBanner").removeClass("showingBanner");
            $(".mobileNav").removeClass("showingNav");
        });
    </script>
</header>
