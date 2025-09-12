<?php
	$redirect = urlencode("https://netcom.magn8.co.uk/api/canvas_test.php");
	$url = "https://netcomtraining.instructure.com/login/oauth2/auth?client_id=247700000000000205&response_type=code&redirect_uri=https://netcom.magn8.co.uk/api/canvas_test.php";
	//$url = "https://netcomtraining.instructure.com/api/v1/accounts";
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      	curl_setopt($ch, CURLINFO_HEADER_OUT, true);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
      	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
          'Content-Type: application/json',
          'Authorization: Bearer ZXwvkFZxJWAmJC9aQh99BhJGVRXXzkDhattmBmryNVRByMwRJRxVXUrY6ZGxcfF3')
      	);

    $result = curl_exec($ch);
	var_dump($url, $result);
    $data = json_decode($result, true);

	

curl_close($ch);

?>