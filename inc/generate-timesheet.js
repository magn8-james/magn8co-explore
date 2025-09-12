let markCell = $(this).parent().prev().prev();
let id = $(this).val();

$.ajax(
{
    type: "POST",
    url: "generate-timesheet.php",
    data: 
    {
        lcid: id
    },
    success: function(date) 
    {
        $(markCell).html("<strong class='docStatus statusUploaded'>Requested</strong>");
        $(markCell).prev().prev().text(date);
    }
});