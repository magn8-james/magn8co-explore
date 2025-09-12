<?php
function get_client_id() {
    return "CBJCHBCAABAAJlP0QlaPpOfjMtdMJyoQhxJ47FP2Iv8w";
}

function get_client_secret() {
    return "IhmdVZit6W2POcwEC5ra5JK8U2KTGS60";
}

function get_base_url() {
    return "https://api.eu1.echosign.com:443/api/rest/v6/";
}

function get_redirect_uri() {
    return "https://b2w.magn8designs.co.uk/esign-callback.php";
}

function build_url($endpoint) {
    return get_base_url() . ltrim($endpoint, "/");
}

function generate_access_token()
{
    // Endpoint URL for obtaining an access token
    $url = 'https://api.eu1.adobesign.com/oauth/v2/token';

    // Prepare the request payload
    $payload = [
        'client_id' => get_client_id(),
        'client_secret' => get_client_secret(),
        'redirect_uri' => get_redirect_uri(),
        'code' => $_GET['code'],
        'grant_type' => 'authorization_code',
    ];

    // Encode the payload as URL-encoded form data
    $postData = http_build_query($payload);

    // Prepare the cURL request
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded',
    ]);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $postData);

    // Execute the cURL request
    $response = curl_exec($curl);
    curl_close($curl);

    // Check if the request was successful
    if ($response) {
        $data = json_decode($response, true);
        return $data['access_token'];
    } else {
        // Request failed, handle the error
        echo 'Failed to generate the access token. Error: ' . curl_error($curl);
        exit();
    }
}


function fetch_agreement_url($id) {

    $url = build_url("agreements/$id/signingUrls");

    var_dump($url);
    // Prepare the cURL request
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $_SESSION['accessToken'],
        'Content-Type: application/json',
    ]);

    // Execute the cURL request
    $response = curl_exec($curl);
    curl_close($curl);

    // Check if the request was successful
    if ($response) {
        var_dump($response);
        $data = json_decode($response, true);
        return $data['url'];
    } else {
        // Request failed, handle the error
        echo 'Failed to get signing url. Error: ' . curl_error($curl);
        exit();
    }
}

function share_agreement($id) {

    $url = build_url("agreements/$id/members/share");

    // Prepare the cURL request
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $_SESSION['accessToken'],
        'Content-Type: application/json',
    ]);

    $payload = [];

    // Encode the payload as URL-encoded form data
    $postData = http_build_query($payload);


    curl_setopt($curl, CURLOPT_POSTFIELDS, '{"shareCreationInfo": [{"email": "ik@elucid8.tech","message": "hello"}]}');


    // Execute the cURL request
    $response = curl_exec($curl);
    curl_close($curl);

    // Check if the request was successful
    if ($response) {
        var_dump($response);

        $data = json_decode($response, true);
        return $data['url'];
    } else {
        // Request failed, handle the error
        echo 'Failed to email agreement. Error: ' . curl_error($curl);
        exit();
    }
}