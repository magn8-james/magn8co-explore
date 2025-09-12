let id = $(this).val();
$.ajax(
{
    type: "POST",
    url: "inc/sms-mark-read.php",
    data: 
    {
        conversationID: id
    },
    success: function(response) 
    {
        console.log(response);
    }
});