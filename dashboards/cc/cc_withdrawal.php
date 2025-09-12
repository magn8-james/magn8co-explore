<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <div class="card">
                        <div class="card-body">
                            <button id="withdrawalsExport" class="btn btn-info btn-md mb-2">Export Data</button>
                            <div class="table-responsive">
                                <table id="withdrawalsTable" class="table display table-bordered table-striped mt-2">
                                    <thead>
                                        <tr>
                                            <th>Learner</th>
                                            <th>Status</th>
                                            <th>Email</th>
                                            <th>Tel</th>
                                            <th>Course</th>
                                            <th>Cohort</th>
                                            <th>Withdraw Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- To be populated by DataTables AJAX call -->
                                    </tbody>
                                </table>
                            <form id="exportWithdrawalsForm" action="dashboards/cc/export_withdrawals.php" method="post" style="display: none;">
                                <input type="hidden" name="searchValue" id="exportWithdrawalsSearchValue">
                                <input type="hidden" name="conditions" id="exportWithdrawalsConditions" value="<?php echo $conditions; ?>">
                            </form>
                            </div>
                        </div>
                    </div>
                    <script>
                        $(document).ready(function () {
                            $(document).on('click', '#withdrawalTab', function() {
                                if ($('#withdrawalsTable_wrapper').length == 0)
                                {
                                    const conditions = <?php echo json_encode($conditions); ?>;

                                    $('#withdrawalsTable').DataTable({
                                        "serverSide": true,
                                        "processing": true,
                                        "ajax": {
                                            "url": "dashboards/cc/cc_withdrawals_data.php",
                                            "type": "POST",
                                            "data": function(d)
                                                {
                                                    d.conditions = conditions;
                                                    d.searchValue = $('#withdrawalsTable_filter input').val(); // Grab the search value dynamically
                                                }
                                        },
                                        "columns": [{
                                                "data": "Learner",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Status",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Email",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Tel",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Course",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Cohort",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "WithdrawDate",
                                                "orderable": true,
                                                "searchable": true,
                                                "render": function(data, type, row) {
                                                    if (type === 'display') {
                                                        return data;
                                                    }
                                                    // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                    if (type === 'sort' && data) {
                                                        const parts = data.split('/');
                                                        return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                    }
                                                    return data;
                                                }
                                            }
                                        ],
                                        "order": [
                                            [0, 'asc']
                                        ],
                                        "displayLength": 25
                                    });
                                }
                            });

                            $('#withdrawalsExport').on('click', function()
                            {
                                var table = $('#withdrawalsTable').DataTable();
                                var searchValue = table.search();

                                $('#exportWithdrawalsSearchValue').value = searchValue;

                                $('#exportWithdrawalsForm').submit();
                            });
                        });
                    </script>
                </div>
			</div>
		</div>
    </div>
</div>