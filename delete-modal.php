<script>
    function setCSSVariables() {
        //NOTE USE THIS TO SET VARIABLES FOR ALL THEMED ELEMENTS IE BUTTONS, TEXT, SIDEBAR ETC
        var r = document.querySelector(':root');
        r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
        r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
        r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
        r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
        r.style.setProperty('--sectionColour', '<?php echo section_colour(); ?>');
    }
    setCSSVariables();
</script>


<link rel="stylesheet" type="text/css" href="dist/css/delete-modal.css">

<?php
echo '
<!-- Delete Confirmation Modal -->
<div class="modal fade custom-modal" id="deleteConfirmModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="deleteConfirmModalLabel">Are you sure?</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                 <span id="deleteMessage"></span>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton">Confirm</button>
            </div>
        </div>
    </div>
</div>';
