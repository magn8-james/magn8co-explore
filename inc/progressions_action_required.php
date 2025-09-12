<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Action Required</h4>
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="actionRequiredTable" class="table display table-bordered table-striped mt-2">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Status</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Last Contact</th>
                                                <th>Contact Type</th>
                                                <th>Contacted By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- To be populated by DataTables AJAX call -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <script>
                            $(document).ready(function () {
                                $(document).on('click', '#actionTab', function() {
                                    if ($('#actionRequiredTable_wrapper').length == 0)
                                    {
                                        const conditions = <?php echo json_encode($conditions); ?>;

                                        $('#actionRequiredTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "action_required_progressions_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.conditions = conditions;
                                                        d.searchValue = $('#actionRequiredTable_filter input').val(); // Grab the search value dynamically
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
                                                    "data": "LastContact",
                                                    "orderable": true,
                                                    "searchable": true,
                                                    "render": function(data, type, row) {
                                                        if (type === 'display' && data)
                                                        {
                                                            // Split the date and time parts
                                                            const [datePart, timePart] = data.split(' at ');
                                                            if (datePart && timePart)
                                                            {
                                                                const [day, month, year] = datePart.split('/');
                                                                const [hour, minute] = timePart.split(':');

                                                                return `${day}/${month}/${year} <br> ${hour}:${minute}`;
                                                            }
                                                            else
                                                            {
                                                                return 'Unknown';
                                                            }
                                                        }

                                                        if (type === 'sort' && data)
                                                        {
                                                            // Convert dd/mm/yyyy hh:mm to yyyy-mm-ddThh:mm for proper sorting
                                                            const [datePart, timePart] = data.split(' at ');
                                                            if (datePart && timePart)
                                                            {
                                                                const [day, month, year] = datePart.split('/');
                                                                const [hour, minute] = timePart.split(':');

                                                                return `${day}/${month}/${year} at ${hour}:${minute}`;
                                                            }
                                                            else
                                                            {
                                                                return 'Unknown';
                                                            }
                                                        }
                                                        return data;
                                                    }
                                                },
                                                {
                                                    "data": "ContactType",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "ContactedBy",
                                                    "orderable": true,
                                                    "searchable": true,
                                                    "render": function(data, type, row) {
                                                        if (data == '')
                                                        {
                                                            return 'Unknown';
                                                        }
                                                        else
                                                        {
                                                            return data;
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
                            });
                        </script>
                    </div>
                </div>
			</div>
		</div>
    </div>
</div>