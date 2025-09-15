<?php
include "load.php";
include "load-esign.php";

$_SESSION['state'] = $state = bin2hex(random_bytes(16));

$authorizationUrl = 'https://secure.eu1.echosign.com/public/oauth?response_type=code'
    . '&client_id=' . urlencode(get_client_id())
    . '&redirect_uri=' . urlencode(get_redirect_uri())
    . '&state=' . urlencode($state)
    . '&scope=' . urlencode("agreement_read agreement_write");

header('Location: ' . $authorizationUrl);

exit();