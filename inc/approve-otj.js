let statusCell = $(this).parent().prev();
let id = $(this).val();

$.ajax(
{
    type: "POST",
    url: "../off-the-job-approval.php",
    data: 
    {
        id: id
    },
    success: function(response) 
    {
        $(statusCell).text("Approved");
    }
});