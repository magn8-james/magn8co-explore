let statusCell = $(this).parent().prev();
let id = $(this).val();

$.ajax(
{
    type: "POST",
    url: "../off-the-job-rejection.php",
    data: 
    {
        id: id
    },
    success: function(response) 
    {
        $(statusCell).text("Rejected");
    }
});