<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Enrolment Forms Sent</h4>
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="enrolSentTable" class="table display table-bordered table-striped mt-2">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Age</th>
                                                <th>Tel</th>
                                                <th>Postcode</th>
                                                <th>Area</th>
                                                <th>Date Added</th>
                                                <th>Course Interest</th>
                                                <th>Owner</th>
                                                <th>Last Update</th>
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
                                $(document).on('click', '#enrolTab', function() {
                                    if ($('#enrolSentTable_wrapper').length == 0)
                                    {
                                        const conditions = <?php echo json_encode($andUser); ?>;

                                        $('#enrolSentTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "dashboards/dpa/dpa_enrol_sent_learners_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.conditions = conditions;
                                                        d.searchValue = $('#enrolSentTable_filter input').val(); // Grab the search value dynamically
                                                    }
                                            },
                                            "columns": [{
                                                    "data": "Name",
                                                    "orderable": true,
                                                    "searchable": true,
                                                    "render": function (data, type, row) {
                                                        return `<a href="get-learner.php?id=${row.leadID}" target="_blank">${row.Name}</a>`;
                                                    }
                                                },
                                                {
                                                    "data": "Email",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Age",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Tel",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Postcode",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Area",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Date Added",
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
                                                },
                                                {
                                                    "data": "Course Interest",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Owner",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Last Update",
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
                            })
                        </script>
                    </div>
                </div>
			</div>
		</div>
    </div>
</div>