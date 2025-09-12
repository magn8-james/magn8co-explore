<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Today's Appointments</h4>
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="appointmentsTable" class="table display table-bordered table-striped mt-2">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Duration</th>
                                                <th>Start</th>
                                                <th>End</th>
                                                <th>Comments</th>
                                                <th>Agent</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <script>
                            $(document).ready(function () {
                                $(document).on('click', '#apptTab', function() {
                                    if ($('#appointmentsTable_wrapper').length == 0)
                                    {
                                        console.log('process');
                                        const conditions = <?php echo json_encode($andBID); ?>;

                                        $('#appointmentsTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "dashboards/dpa/dpa_appointments_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.conditions = conditions;
                                                        d.searchValue = $('#appointmentsTable_filter input').val(); // Grab the search value dynamically
                                                    }
                                            },
                                            "columns": [{
                                                    "data": "Learner Name"
                                                },
                                                {
                                                    "data": "Email"
                                                },
                                                {
                                                    "data": "Tel"
                                                },
                                                {
                                                    "data": "Duration"
                                                },
                                                {
                                                    "data": "Start"
                                                },
                                                {
                                                    "data": "End"
                                                },
                                                {
                                                    "data": "Comments"
                                                },
                                                {
                                                    "data": "Agent"
                                                },
                                                {
                                                    "data": "Status"
                                                }
                                            ],
                                            "order": [
                                                [0, 'asc']
                                            ],
                                            "displayLength": 25
                                        });
                                    }
                                });
                            })
                        </script>
                    </div>
                </div>
			</div>
		</div>
    </div>
</div>