<header class="topbar">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">    
                 <img src="assets/images/rr-logo-white.jpg" width="95%" alt="homepage" />
            </a>					
        </div>
        <div class="navbar-collapse">
            <ul class="navbar-nav mr-auto">
                
                <li class="nav-item">
                    <form class="app-search d-none d-md-block d-lg-block" action="search-results.php" method="post">
                        <input type="text" class="form-control" name="search" placeholder="Search & enter">
                    </form>
                </li>
            </ul>
			<div class="top_welcome">
				<?php 
                $hour = date('H');
                if($hour >= '00' && $hour <= '11'){ $salutation = "morning"; } elseif($hour >= '12' && $hour <= '18'){ $salutation = "afternoon"; } else { $salutation = "evening"; }		
				?>
				<p>Good <?php echo $salutation." ".$_SESSION['admin_user'];?></p>
			</div>

				<li class="nav-item dropdown logout" type="none" style="padding:0 20px;">
                    <a class="waves-effect waves-dark" href="logout.php" aria-expanded="false">
                        <i class="icon-logout"></i>
                        <span class="hide-menu">Log Out</span>
                    </a>
                </li>

        </div>
    </nav>
</header>
