let id = $(this).val();
$.ajax(
{
    type: "POST",
    url: "inc/sms-mark-unread.php",
    data: 
    {
        conversationID: id
    },
    success: function(response) 
    {
        console.log(response);
    }
});