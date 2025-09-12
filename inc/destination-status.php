<h4 class="card-title mt-4">Destination Tracking Statuses </h4>
<div class="table-responsive m-t-40">
    <table class="table display table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Status</th>
                <td>Cases in Status</td>
                <th>Tools</th>
            </tr>
        </thead>
        <tbody class="destination_row_position">
            <?php 
                $statuses = $scdb->get_results("SELECT * FROM destination_status ORDER BY ordering ASC");
                foreach($statuses as $status){
                    $st_count = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE destination_status = '".$status->ID."'");
            ?>
            <tr id="<?php echo $status->ID;?>">
                <td><?php echo $status->ordering;?></td>
                <td><?php echo $status->status;?></td>	
                <td><?php echo $st_count;?></td>
                <td>
                    <?php 
                        if($st_count == 0)
                        { 
                            if($status->active == 1)
                            {
                        ?>
                                <a href="deactivate-destination-status.php?id=<?php echo $status->ID;?>" style="color: forestgreen;cursor: pointer;" title="Turn off Cases"><i class="fas fa-check-circle fa-lg"></i></a>
                        <?php 
                            } 
                            else 
                            {
                        ?>
                                <a href="toggle-item.php?table=destination_status&id=<?php echo $ut->ID;?>&origin=view-learner" style="color: red;" title="Turn On Cases"><i class="fas fa-ban fa-lg"></i></a>
                        <?php 
                            } 
                        } 
                    ?>
                </td>
            </tr>
            <?php 
                } 
            ?>
        </tbody>
    </table>
</div>