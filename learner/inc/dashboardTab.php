<div class="row ml-0 mr-0 mt-2">
    <div class="col-9">
        <table id="example" class="table display">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Contact</th>
                    <th>Learners Onboarded</th>
                    <th>Learners Attended</th>
                    <th>Minimum Fee</th>
                    <th>Learner Fee</th>
                    <th>Estimated Revenue</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Back 2 Work</td>
                    <td>test@test.com</td>
                    <td>1200</td>
                    <td>340</td>
                    <td>£1,000</td>
                    <td>£3.50</td>
                    <td>£2,190</td>
                </tr>
                <tr>
                    <td>Castleview</td>
                    <td>test@castle.com</td>
                    <td>700</td>
                    <td>260</td>
                    <td>£600</td>
                    <td>£4</td>
                    <td>£1,640</td>
                </tr>
                <tr>
                    <td>Forward Step Training</td>
                    <td>test@forward.com</td>
                    <td>1200</td>
                    <td>340</td>
                    <td>£1,000</td>
                    <td>£3.50</td>
                    <td>£2,190</td>
                </tr>
                <tr>
                    <td>Health & Safety Training</td>
                    <td>test@safety.com</td>
                    <td>700</td>
                    <td>260</td>
                    <td>£600</td>
                    <td>£4</td>
                    <td>£1,640</td>
                </tr>
                <tr>
                    <td>Orange Box</td>
                    <td>test@orange.com</td>
                    <td>1200</td>
                    <td>340</td>
                    <td>£1,000</td>
                    <td>£3.50</td>
                    <td>£2,190</td>
                </tr>
                <tr>
                    <td>PET-XI</td>
                    <td>test@PET.com</td>
                    <td>700</td>
                    <td>260</td>
                    <td>£600</td>
                    <td>£4</td>
                    <td>£1,640</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="col-3">
        <div class="card ticketDetails mr-2">
            <div class="card-body">
                <div class="row ticketDetailsTitle ml-0 mr-0">
                    <h3>Monthly Overview:</h3>
                    <button type="submit" name="updateTicketDetails" value="updateTicketDetails" class="btn btn-md btn-info btn-hub hidden" id="updateTicketDetails"><strong>Save Changes</strong></button>
                </div>
                <div class="form-group row mb-0 mt-2">
                    <div class="col-6">
                        <label for="ticketCategory" class="ticketSelect">Learners Onboarded:</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                            <input type="text" value="5,700" class="form-control" disabled>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0 mt-2">
                    <div class="col-6">
                        <label for="ticketCategory" class="ticketSelect">Learners Attended:</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user-graduate"></i></span></div>
                            <input type="text" value="1,800" class="form-control" disabled>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0 mt-2">
                    <div class="col-6">
                        <label for="ticketCategory" class="ticketSelect">Estimated Revenue:</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-coins"></i></span></div>
                            <input type="text" value="£11,490" class="form-control" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(function () {
        $('#clients').DataTable(
            {
            "order": [
                [0, 'asc']
            ],
            "displayLength": 25
        });
    });
</script>