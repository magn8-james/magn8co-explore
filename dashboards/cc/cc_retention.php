<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <div class="card">
                        <div class="card-body">
                            <button id="retentionsExport" class="btn btn-info btn-md mb-2">Export Data</button>
                            <div class="table-responsive">
                                <table id="retentionsTable" class="table display table-bordered table-striped mt-2">
                                    <thead>
                                        <tr>
                                            <th>Learner</th>
                                            <th>Status</th>
                                            <th>Email</th>
                                            <th>Tel</th>
                                            <th>Course</th>
                                            <th>Cohort</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- To be populated by DataTables AJAX call -->
                                    </tbody>
                                </table>
                                <form id="exportRetentionsForm" action="dashboards/cc/export_retentions.php" method="post" style="display: none;">
                                    <input type="hidden" name="searchValue" id="exportRetentionsSearchValue">
                                    <input type="hidden" name="conditions" id="exportRetentionsConditions" value="<?php echo $conditions; ?>">
                                </form>
                            </div>
                        </div>
                    </div>
                    <script>
                        $(document).ready(function () {
                            $(document).on('click', '#retWithShow', function() {
                                if ($('#retentionsTable_wrapper').length == 0)
                                {
                                    const conditions = <?php echo json_encode($conditions); ?>;

                                    $('#retentionsTable').DataTable({
                                        "serverSide": true,
                                        "processing": true,
                                        "ajax": {
                                            "url": "dashboards/cc/cc_retentions_data.php",
                                            "type": "POST",
                                            "data": function(d)
                                                {
                                                    d.conditions = conditions;
                                                    d.searchValue = $('#retentionsTable_filter input').val(); // Grab the search value dynamically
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
                                            }
                                        ],
                                        "order": [
                                            [0, 'asc']
                                        ],
                                        "displayLength": 25
                                    });
                                }
                            });

                            $('#retentionsExport').on('click', function()
                            {
                                var table = $('#retentionsTable').DataTable();
                                var searchValue = table.search();

                                $('#exportRetentionsSearchValue').value = searchValue;

                                $('#exportRetentionsForm').submit();
                            });
                        });
                    </script>
                </div>
			</div>
		</div>
    </div>
</div>