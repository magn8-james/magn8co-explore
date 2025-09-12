<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Recruiter Check Report</h4>
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="recruiterCheckTable" class="table display table-bordered table-striped mt-2">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Doc Type</th>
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
                                $(document).on('click', '#formsShow', function() {
                                    if ($('#recruiterCheckTable_wrapper').length == 0)
                                    {
                                        const conditions = <?php echo json_encode($andUser); ?>;

                                        $('#recruiterCheckTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "dashboards/dpa/dpa_recruiter_check_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.conditions = conditions;
                                                        d.searchValue = $('#recruiterCheckTable_filter input').val(); // Grab the search value dynamically
                                                    }
                                            },
                                            "columns": [
                                                {
                                                    "data": "Learner Name",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Doc Type",
                                                    "render": function (data, type, row) {
                                                        console.log('Doc Type Data:', data); // Debugging output
                                                        if (!data) return "";
                                                        const docTypes = data.split(',');
                                                        let formatted = '';
                                                        docTypes.forEach(doc => {
                                                            const [docID, fileType] = doc.split(':');
                                                            formatted += `<a href="view-learner-signed-doc.php?did=${docID}" target="_blank">${fileType}</a><br>`;
                                                        });
                                                        return formatted;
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