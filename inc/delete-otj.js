let statusCell = $(this).parent().prev();
let id = $(this).val();

if (window.confirm("Are you sure you want to delete this OTJ record?"))
{
    $.ajax(
    {
        type: "POST",
        url: "../off-the-job-deletion.php",
        data: 
        {
            id: id
        },
        success: function(response) 
        {
            $(statusCell).closest("tr").remove();
        }
    });
}