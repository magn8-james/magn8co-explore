let markCell = $(this).parent().prev().prev();
let id = $(this).val();

$.ajax(
{
    type: "POST",
    url: "../esign-timesheet.php",
    data: 
    {
        tid: id
    },
    success: function(date) 
    {
        if (date != "Unchanged")
        {
            $(markCell).html("<strong class='docStatus statusAccepted'>Signed</strong>");
            $(markCell).prev().prev().prev().text(date);
        }
    }
});