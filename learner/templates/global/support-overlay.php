<?php $aul = $_SESSION['aul'];?>
<button class="supportOverlay" id="supportOverlay" onclick="openSupport()"><i class="far fa-comment-alt"></i></button>

<div class="supportBox" id="supportBox">
    <form action="submit_ticket.php" class="form-container">
        <h3>Create A Support Ticket</h3>

        <div class="form-group row mt-1">
            <div class="col-12">
                <label for="supportCategory" class="control-label">Related Area</label>
                <div class="input-group">
                    <select class="form-control" name="supportCategory">
                        <option value="Other" selected>Other</option>
                        <option value="Reports">Reports</option>
                        <option value="Funders">Funders</option>
                        <option value="Courses">Courses</option>
                        <option value="Employers">Employers</option>
                        <option value="Job Centres">Job Centres</option>
                        <option value="Learners">Learners</option>
                        <option value="ILR">ILR</option>
                        <option value="Tools">Tools</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group row mt-1">
            <div class="col-12">
                <label for="supportMessage" class="control-label">What do you need?*</label>
                <div class="input-group">
                    <textarea name="supportMessage" class="form-control supportMessage" placeholder="Please explain what you need help with..." rows="5" oninput='this.style.height = "";this.style.height = this.scrollHeight + 3 + "px"' required></textarea>
                </div>
            </div>
        </div>
        <div class="supportBtns">
            <button type="submit" class="btn btn-support">Submit Ticket</button>
            <button type="button" class="btn btn-support" onclick="closeSupport()">Close</button>
        </div>
    </form>
</div>

<style>
    .supportOverlay
    {
        position: fixed;
        bottom: 25px;
        right: 15px;
        width: 50px;
        height: 50px;

        border: none;
        border-radius: 20px;

        background-color: <?php echo header_colour() ?>;
        color: white;

        font-size: 20px;
        z-index: 100;

        box-shadow: 0px 3px 6px 0px black;

        transition-duration: 0.2s;
    }

    .supportOverlay:hover
    {
        border-radius: 10px;
        background-color: <?php echo secondary_colour() ?>;
    }

    .supportBox
    {
        display: none;
        position: fixed;
        bottom: 25px;
        right: 15px;
        width: 350px;
        height: fit-content;
        padding: 10px;

        border: none;
        border-radius: 10px;

        background-color: <?php echo secondary_colour() ?>;
        color: white;

        box-shadow: 0px 3px 6px 0px black;

        z-index: 100;
    }

    .supportMessage
    {
        max-height: 400px;
    }

    .supportBtns
    {
        display: flex;
        justify-content: space-between;
    }

    .btn-support
    {
        width: 48%;
        height: 40px;
        background-color: <?php echo header_colour() ?>;
        color: white;
    }

    .btn-support:hover
    {
        color: white;
    }
</style>
<script>
    function openSupport() 
    {
        document.getElementById("supportBox").style.display = "block";
        document.getElementById("supportOverlay").style.display = "none";
    }

    function closeSupport() 
    {
        document.getElementById("supportBox").style.display = "none";
        document.getElementById("supportOverlay").style.display = "block";
    }
</script>