<div class="row mt-4">
    <div class="col-12">
		
		<div class="dashcont mt-4">
					<div class="mt-5 text-center text-lg-left">
                        <h3 class="dashtitle"><strong>Funding Spend Report</strong></h3>
                    </div>
					<div class="mt-3 row">
                        <div class="col-12 col-md-4 text-center">
                            <div class="card">
                                <div class="card-body">                        
                                    <h4 class="card-title section_title">Total Spend</h4>									
                                    <h2 class="dashval"><?php echo $tot_leads;?></h2>
                                    <h4 class="card-title section_title mt-4">% of Target</h4>
                                    <div class="gaugejs-box">
                                        <canvas id="totalleads" class="gaugejs">guage</canvas>
                                    </div>
                                    <p>Currently at <b><?php echo number_format($current_per,2);?>%</b> of monthly target.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 text-center">  
                            <div class="card">
                                <div class="card-body"> 
                                    <h4 class="card-title section_title">Average Daily Spends</h4>	
                                    <h2 class="dashval"><?php echo number_format($ave_daily_leads,0);?></h2>
                                    <h4 class="card-title section_title mt-4">Required Daily % Increase</h4>
                                    <div class="gaugejs-box">
                                        <canvas id="adleads" class="gaugejs">guage</canvas>
                                    </div>
                                    <p>Increase your daily lead average by <b><?php echo number_format($increase_per,2);?>%</b>.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 text-center">
                            <div class="card">
                                <div class="card-body"> 
                                    <h4 class="card-title section_title">Projected Spend</h4>
                                    <h2 class="dashval"><?php echo number_format($projected_leads,0);?></h2>
                                    <h4 class="card-title section_title mt-4">Projected % of Target</h4>
                                    <div class="gaugejs-box">
                                        <canvas id="projectedleads" class="gaugejs">guage</canvas>
                                    </div>						
                                    <p>You will reach <b><?php echo number_format($proj_per,2);?>%</b> of target.</p>
                                </div>
                            </div>
                        </div>
                    </div>
					
				</div>
    </div>

</div>