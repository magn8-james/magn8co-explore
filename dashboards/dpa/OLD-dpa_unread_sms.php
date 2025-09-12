<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Unread SMS Conversations</h4>
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-end">
                                    <strong class="mr-3" style="align-self: center;">With Selected:</strong>
                                    <button class="btn btn-success btn-md mr-1" id="markRead">Mark Read</button>
                                </div>
                                <div class="table-responsive">
                                    <table id="unreadSMSTable" class="table display table-bordered table-striped mt-2">
                                        <thead>
                                            <tr>
                                                <th>Number</th>
                                                <th style="max-width: 500px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Last Message</th>
                                                <th>Time Sent</th>
                                                <th>Agent</th>
                                                <th class="d-flex justify-content-center align-items-center">
                                                    <div>Select</div>
                                                    <input type="checkbox" class="jp-tick checkAllConversations ml-3">
                                                </th>
                                                <th style="text-align: center; min-width: 300px;">Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <script>
                            $(".checkAllConversations").click(function (e)
                            {
                                e.stopPropagation();
                                let checked = $(this).is(":checked")
                                $('.selectList').each(function() 
                                {
                                    $(this).prop('checked', checked);
                                });
                            });

                            $("#markRead").click(function ()
                            {
                                let selected = [];
                                $('.selectList:checked').each(function() 
                                {
                                    selected.push($(this).val());
                                });

                                $.ajax(
                                {
                                    url: 'mark-selected-read-dpa.php',
                                    type: 'POST',
                                    data: 
                                    {
                                        conversations: selected
                                    },
                                    success: function(response) 
                                    {
                                        selected.forEach(function(conversationID) 
                                        {
                                            let checkbox = $('input[type="checkbox"][value="' + conversationID + '"]');
                                            $(checkbox).parent().parent().css("background-color", "#FFFFFF");
                                        });
                                        setTimeout(function () 
                                        { 
                                            alert('Marked selected conversations as "read" successfully!');
                                        }, 1);
                                    },
                                    error: function(xhr, status, error) 
                                    {
                                        alert('There was an error marking these conversations as "read", leave the page and try again. If this problem persists, please contact Magn8.');
                                    }
                                });
                            });

                            $(document).ready(function () {
                                $(document).on('click', '#taskShow', function() {
                                    if ($('#unreadSMSTable_wrapper').length == 0)
                                    {
                                        const conditions = <?php echo json_encode($conditions); ?>;
                                        const whereAdminUser = <?php echo json_encode($whereAdminUser); ?>;

                                        $('#unreadSMSTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "dashboards/dpa/dpa_unread_sms_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.whereAdminUser = whereAdminUser;
                                                        d.searchValue = $('#unreadSMS_filter input').val(); // Grab the search value dynamically
                                                    }
                                            },
                                            "columns": [{
                                                    "data": "Number"
                                                },
                                                {
                                                    "data": "Last Message"
                                                },
                                                {
                                                    "data": "Time Sent"
                                                },
                                                {
                                                    "data": "Agent"
                                                },
                                                {
                                                    "data": "Select",
                                                    "render": function(data, type, row)
                                                    {
                                                        return '<div class="text-center"><input type="checkbox" class="jp-tick selectList" style="text-align: center;" value="' + row.Select + '"></div>';
                                                    }
                                                },
                                                {
                                                    "data": "Tools",
                                                    "render": function(data, type, row)
                                                    {
                                                        if (row.LearnerID != 0)
                                                        {
                                                            var buttons = '<div class="text-center"><button class="btn btn-success btn-md" name="viewLearner" value="' + row.LearnerID + '">View Learner</button> &nbsp; <button class="btn btn-info btn-md" name="viewConversation" value="' + row.Select + '">View Conversation</button></div>';
                                                        }
                                                        else
                                                        {
                                                            var buttons = '<div class="text-center"><button class="btn btn-info btn-md" name="viewConversation" value="' + row.Select + '">View Conversation</button></div>';
                                                        }

                                                        return buttons;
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
                            
                            $(document).on('click', 'button[name="viewLearner"]', function() {
                                const learnerID = $(this).val();
                                const url = `get-learner.php?id=${learnerID}`;
                                window.open(url, '_blank');
                            });

                            $(document).on('click', 'button[name="viewConversation"]', function() {
                                const smsID = $(this).val();
                                const url = `https://netcom.magn8.co.uk/view-conversation.php?cid=${smsID}`;
                                window.open(url, '_blank');
                            });
                        </script>
                    </div>
                </div>
			</div>
		</div>
    </div>
</div>