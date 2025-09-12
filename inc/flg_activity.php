<?php
$flgID = $scdb->get_var("SELECT flgID FROM leads WHERE ID = '" . $cus['ID'] . "'");
$activities = $scdb->get_results("SELECT * FROM flg_activity_dump WHERE leadid = '" . $flgID  . "'");
$types = $scdb->get_results("SELECT DISTINCT type FROM flg_activity_dump");
//var_dump($types);
?>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="col-12">
                    <h4 class="card-title section_title">Activity Record</h4>

                    <div class="col-sm-12">
                        <label for="activityType" class="col-sm-12 control-label">Activity Type</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                            <select name="activityType" class="form-control" onchange="fetchNotesForSelectedType()">
                                <option value="" selected>--- Please Select ---</option>
                                <?php
                                foreach ($types as $type) {
                                    if ($type->type == "") {
                                        $type->type = "Not Assigned";
                                    }
                                ?>
                                    <option value="<?php echo $type->type; ?>"><?php echo $type->type; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>


                    <div class="row mt-4">


                        <!-- Notification for no notes found -->
                        <div id="no-notes-found" class="alert alert-danger hidden col-sm-8 ml-3">
                            <h4>No notes were found for the selected activity type.</h4>
                        </div>

                        <!-- Activity List and TinyMCE in a Row (Side by Side) -->
                        <div class="col-sm-4">
                            <div id="activity-records" class="activity-list"></div>
                        </div>

                        <!-- TinyMCE Editor for activity details (initially hidden) -->
                        <div class="col-sm-8">
                            <div id="activity-details" class="activity-details hidden">
                                <textarea id="activityContent" class="tinymce"></textarea>
                            </div>
                        </div>

                        <!-- Activity Cards (hidden by default) -->
                        <div class="col-sm-12 mt-3">
                            <div id="activity-cards" class="activity-cards hidden"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<script src="assets/node_modules/tinymce/tinymce.min.js"></script>


<script>
    // Initialize TinyMCE for non-editable mode with a default height of 400px
    tinymce.init({
        selector: '#activityContent',
        menubar: false,
        toolbar: false,
        readonly: 1,
        height: 400,
        width: '100%',
        setup: function(editor) {
            editor.on('init', function() {
                editor.setContent('<p>Select an activity to view details</p>');
            });
        }
    });

    function fetchNotesForSelectedType() {
        //get the selected activity type and leadID
        var selectedActivity = $("select[name='activityType']").val();
        var leadID = <?php echo $flgID ?>;

        //hide activity details and activity list while fetching
        $('#activity-details').addClass('hidden');
        $('#activity-records').empty();
        $('#activity-cards').empty().addClass('hidden');

        //fetch activities via AJAX
        $.ajax({
            type: "POST",
            url: "fetch-flg-notes.php",
            contentType: "application/x-www-form-urlencoded",
            dataType: "json",
            data: {
                leadID: leadID,
                activityType: selectedActivity,
            },
            success: function(response) {
                console.log('Response:', response);

                //check if response has an error property
                if (response.error) {
                    handleNoNotesFound();
                } else if (response.length === 0) {
                    //when no records are found
                    handleNoNotesFound();
                } else {
                    //notes found, render them
                    $('#activity-details').removeClass('hidden');
                    $('#activity-records').removeClass('hidden');
                    $('#no-notes-found').addClass('hidden');
                    renderActivityList(response);
                    loadActivityDetails(0); // Automatically load the first activity
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                console.log('XHR:', xhr.responseText);
            }
        });
    }

    function renderActivityList(records) {
        $("#activity-records").empty();

        if (records.length === 0) {
            $("#activity-records").addClass('hidden');
            return;
        }

        window.activityRecords = records;

        //loop through records to create a clickable list item for each one
        $.each(records, function(index, record) {
            var card = `
            <div class="activity-item mb-3" onclick="loadActivityDetails(${index})">
                <h5 class="activity-title">${record.field1 || 'No Title'}</h5>
                <p class="activity-preview">Click to view details</p>
                <small class="text-muted">${record.datetime || 'N/A'}</small>
            </div>
            `;
            $("#activity-records").append(card);
        });

        $("#activity-records").removeClass('hidden');
    }

    function loadActivityDetails(index) {
        var selectedRecord = window.activityRecords[index];

        //check if field2 exists 
        if (selectedRecord.field2) {
            var emailContent = selectedRecord.field2.replace(/READFILE\s*/, '').trim();
            emailContent = emailContent.replace(/(\s*\n\s*)+/g, '\n');
            emailContent = emailContent.replace(/\n/g, '<br/>');
            tinymce.get('activityContent').setContent(emailContent);

            //hide cards and show the TinyMCE editor
            $('#activity-cards').addClass('hidden');
            $('#activity-details').removeClass('hidden');
            $('#activity-records').removeClass('hidden');
        } else {
            //hide the TinyMCE editor and show the cards
            $('#activity-details').addClass('hidden');
            $('#activity-cards').empty().removeClass('hidden');

            //loop through all the records without field2 and render cards
            window.activityRecords.forEach((record) => {
                if (!record.field2) {
                    var card = `
                <div class="activity-card mb-3">
                    <div class="activity-card-content">
                        <h5 class="activity-title">${record.field1 || 'No Title'}</h5>
                        <small class="text-muted">${record.datetime || 'N/A'}</small>
                    </div>
                </div>`;
                    $("#activity-cards").append(card);
                }
            });

            //hide the activity list when showing cards
            $('#activity-records').addClass('hidden');
        }
    }



    function handleNoNotesFound() {
        // Hide activity details and activity list, show no notes notification
        $('#activity-details').addClass('hidden');
        $('#activity-records').addClass('hidden');
        $('#activity-cards').addClass('hidden');
        $('#no-notes-found').removeClass('hidden');
    }
</script>
<style>
    .row {
        display: flex;
        flex-wrap: wrap;
    }

    .activity-cards {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: flex-start;
        width: 100%;
    }

    .activity-card {
        width: 100%;
        max-width: 250px;
        height: auto;
        border-radius: 15px;
        border: 1px solid #ddd;
        background-color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        padding: 20px;
    }


    .activity-card-content {
        position: relative;
        z-index: 2;
        color: #333;
        text-align: left;
    }

    .activity-card h5 {
        font-size: 16px;
        font-weight: normal;
        margin-bottom: 10px;
    }

    .activity-card small {
        font-size: 14px;
        color: #666;
    }


    .activity-card::before {
        content: '';
        position: absolute;
        top: -50px;
        left: -50px;
        width: 300px;
        height: 300px;
        background: white;
        opacity: 0.1;
        filter: blur(50px);
        z-index: 1;
    }


    #activity-records {
        max-height: 500px;
        overflow-y: auto;
        border-right: 1px solid #ddd;
    }


    .activity-item {
        padding: 10px;
        cursor: pointer;
        border-bottom: 1px solid #ccc;
        transition: background-color 0.3s;
    }

    .activity-item:hover {
        background-color: #f0f0f0;
    }

    .activity-title {
        font-size: 16px;
        font-weight: bold;
    }

    .activity-preview {
        font-size: 14px;
        color: #888;
    }

    /*utility class to hide elements */
    .hidden {
        display: none;
    }

    /* stretches out the actviity details part */
    .activity-details {
        height: 100%;
    }

    /* mce editor full width  */
    .tox {
        height: 100%;
    }

    .tox-editor-container {
        width: 100%;
        max-width: 100%;
    }
</style>