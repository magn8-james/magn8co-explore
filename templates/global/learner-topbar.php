<?php 
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);
    $image_path = '../assets/images/' . img_prefix() . '-logo.png';
?>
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
<header class="topbar">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">    
                <img src="<?php echo $image_path ?>" width="95%" alt="homepage" />
            </a>					
        </div>
        <div class="navbar-collapse">
            <ul class="navbar-nav mr-auto">
                
            </ul>
			<div class="top_welcome d-none d-md-block">
				<?php 
                    $hour = date('H');
                    if($hour >= '00' && $hour <= '11')
                    { 
                        $salutation = "morning"; 
                    } 
                    elseif($hour >= '12' && $hour <= '18')
                    { 
                        $salutation = "afternoon"; 
                    } 
                    else 
                    { 
                        $salutation = "evening"; 
                    }		
				?>
				<p>Good <?php echo $salutation." ".$_SESSION['admin_user'];?></p>
			</div>

            <li class="nav-item dropdown logout" type="none" style="padding:0 20px;">
                <a class="waves-effect waves-dark" href="logout.php" aria-expanded="false">
                    <button type="button" class="btn btn-info btn-md" style="background-color:<?php echo header_colour() ?>;">Logout</button>
                </a>
            </li>
        </div>
    </nav>
</header>
