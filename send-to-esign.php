<?php
include "load.php";
include "load-esign.php";

$cus = getCustomer();

if (!$cus) die();

if (!$_SESSION['accessToken']) {
    header("Location: boot-esign.php");
}

$filePath = $_SERVER['DOCUMENT_ROOT'] . "/uploaded_docs/" . $scdb->get_var("SELECT docName FROM learner_docs WHERE leadID = $cus[ID] AND displayName = 'Enrolment Form - Merged (Unsigned)' ORDER BY ID DESC");

function sendForSignature($transientDocumentId) {

    $url = build_url('agreements');

    global $auid, $scdb, $cus;

    $au = $scdb->get_row("SELECT * FROM admin_users WHERE userID = $auid", ARRAY_A);

    $payload = [
        'fileInfos' => [
            [
                'transientDocumentId' => $transientDocumentId
            ]
        ],
        'name' => 'Test Agreement',
        'participantSetsInfo' => [
            [
                'order' => 1,
                'role' => 'SIGNER',
                'memberInfos' => [
                    [
                        'email' => $cus['emailAddress']
                    ]
                ]
            ], [
                'order' => 2,
                'role' => 'SIGNER',
                'memberInfos' => [
                    [
                        'email' => $au['emailAddress']
                    ]
                ]
            ]
        ],
        'signatureType' => 'ESIGN',
        'state' => 'IN_PROCESS'
    ];

    // Encode the payload as JSON
    $jsonData = json_encode($payload);

    // Prepare the cURL request
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $_SESSION['accessToken'],
        'Content-Type: application/json',
    ]);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);

    // Execute the cURL request
    $response = curl_exec($curl);
    curl_close($curl);

    // Check if the request was successful
    if ($response) {
        $data = json_decode($response, true);
        return $data['id'];
    } else {
        // Request failed, handle the error
        echo 'Failed to send the document for signature. Error: ' . curl_error($curl);
        exit();
    }
}

$curlFile = new CURLFile($filePath);

// Prepare the cURL request
$url = build_url('transientDocuments');

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $_SESSION['accessToken'],
    'Content-Type: multipart/form-data',
]);

curl_setopt($curl, CURLOPT_POSTFIELDS, [
    'File' => $curlFile
]);

// Execute the cURL request
$response = curl_exec($curl);
curl_close($curl);

// Check if the request was successful
if ($response) {
    $data = json_decode($response, true);

    if($data['code'] == 'INVALID_ACCESS_TOKEN') {
        header('Location: boot-esign.php');
    }

    $transientDocumentId = $data['transientDocumentId'];

    // Use the transient document ID to send the document for signature
    $agreementID = sendForSignature($transientDocumentId);

    //share_agreement($agreementID);

    $agreementUrl = fetch_agreement_url($agreementID);

    // Redirect the user to the Adobe Sign agreement URL
    header('Location: ' . $agreementUrl);
    exit();
} else {
    // Request failed, handle the error
    echo 'Failed to upload the file. Error: ' . curl_error($curl);
}