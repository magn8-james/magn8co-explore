<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
header('Content-Type: application/json');
$json = file_get_contents('php://input');
$data = json_decode($json, true);
require_once '../load_api.php';
$startTime = microtime(true);
$responses = [
    1 => ['status' => 'OK', 'info' => 'Success'],
    -1 => ['status' => 'NO CONTACT DETAILS', 'info' => 'No contact phone or email provided'],
    -99 => ['status' => 'ERR_INTERNAL', 'info' => 'Internal Error'],
];
$code = 0;
$custID = 0;

    $name = isset($data['name']) ? $data['name'] : '';
    $tel = isset($data['phone_number']) ? $data['phone_number'] : '';
    $email = isset($data['e_mail']) ? $data['e_mail'] : '';
    $whereLive = isset($data['where_do_you_live']) ? $data['where_do_you_live'] : '';
    $postcode = isset($data['whats_your_postcode']) ? $data['whats_your_postcode'] : '';
    $correct_answers = isset($data['correct_answers']) ? $data['correct_answers'] : '';
    $utm_source = isset($data['utm_source']) ? $data['utm_source'] : '';
    $utm_medium = isset($data['utm_medium']) ? $data['utm_medium'] : '';
    $utm_term = isset($data['utm_term']) ? $data['utm_term'] : '';
    $utm_campaign = isset($data['utm_campaign']) ? $data['utm_campaign'] : '';
    $utm_content = isset($data['utm_content']) ? $data['utm_content'] : '';


    $inserted = $scdb->insert('playable_test',['name' => $name, 'emailAddress' => $email, 'tel' => $tel, 'whereLive' => $whereLive, 'postcode' => $postcode, 'correct_answers' => $correct_answers, 'utm_source' => $utm_source, 'utm_medium' => $utm_medium, 'utm_term' => $utm_term, 'utm_campaign' => $utm_campaign, 'utm_content' => $utm_content, 'catchall' => $data]);

    $lastID = $scdb->get_results("SELECT * FROM playable_test ORDER BY ID DESC", ARRAY_A)[0];

    if($lastID){
        $code = 1;
        $custID = $lastID['ID'];
    }


$response = [
    'code' => $data,
    'response' => $responses[$code],
    'custID' => $custID,
    'responseTime' => microtime(true) - $startTime,
    'timestamp' => date('Y-m-d H:i:s')
];
die(json_encode($response));

?>