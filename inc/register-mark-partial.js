let markCell = $(this).parent().prev().prev();
let id = $(this).val();
let sessionID = $("#sessionID").val();

$.ajax(
{
    type: "POST",
    url: "mark-register.php",
    data: 
    {
        sid: sessionID,
        lid: id,
        mark: "Partial Session"
    },
    success: function(data) 
    {
        $(markCell).text("Partial Session");
    }
});