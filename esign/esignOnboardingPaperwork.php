<?php
include 'validate.php';
session_start();

// Get parameters
$type = $_GET['type'] ?? 1;
$docID = $_GET['docID'] ?? 0;

//get document information
$doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $docID . "';");
$lid = $doc->leadID;

//get learner details
$learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . $lid);
$learnerSignature = $_SESSION['learner_signature'] ?? '';

//define signature and text coordinates for each paperwork type
$coordinateArrays = [
    1 => [ // Neca Paperwork
        'signatures' => [
            ['page' => 14, 'x' => 83.6, 'y' => 140, 'width' => 112, 'height' => 12.7],
            ['page' => 23, 'x' => 60.32, 'y' => 111.48, 'width' => 58.56, 'height' => 10.58],

        ],
        'texts' => [
            ['page' => 14, 'text' => date('d-m-Y'), 'x' => 82.9, 'y' => 168, 'size' => 10],

        ]
    ],
    2 => [ // Cumbria Paperwork
        'signatures' => [
            ['page' => 14, 'x' => 83.6, 'y' => 140, 'width' => 112, 'height' => 12.7],
            ['page' => 23, 'x' => 60.32, 'y' => 111.48, 'width' => 58.56, 'height' => 10.58],

        ],
        'texts' => [
            ['page' => 14, 'text' => date('d-m-Y'), 'x' => 82.9, 'y' => 168, 'size' => 10],

        ]
    ],
    3 => [ // Cheshire/Warrington Paperwork
        'signatures' => [
            ['page' => 14, 'x' => 83.6, 'y' => 140, 'width' => 112, 'height' => 12.7],
            ['page' => 23, 'x' => 60.32, 'y' => 111.48, 'width' => 58.56, 'height' => 10.58],

        ],
        'texts' => [
            ['page' => 14, 'text' => date('d-m-Y'), 'w' => 82.9, 'y' => 168, 'size' => 10],

        ]
    ],
    4 => [ // Devon Paperwork
        'signatures' => [
            ['page' => 4, 'x' => 71.96, 'y' => 208, 'width' => 130, 'height' => 9.52],
            ['page' => 17, 'x' => 45.86, 'y' => 126.29, 'width' => 71.96, 'height' => 8.11],

        ],
        'texts' => [
            ['page' => 4, 'text' => date("jS F Y"), 'x' => 71.97, 'y' => 221.96, 'size' => 12],
            ['page' => 17, 'text' => date("jS F Y"), 'x' => 43.39, 'y' => 141.95, 'size' => 12],
        ]
    ],
    5 => [ // GLA Paperwork
        'signatures' => [
            ['page' => 14, 'x' => 83.6, 'y' => 140, 'width' => 112, 'height' => 12.7],
            ['page' => 23, 'x' => 60.32, 'y' => 111.48, 'width' => 58.56, 'height' => 10.58],

        ],
        'texts' => [
            ['page' => 14, 'text' => date('d-m-Y'), 'x' => 82.9, 'y' => 168, 'size' => 10],

        ]
        ],
    6 => [ // Cornwall Paperwork
        'signatures' => [
            ['page' => 18, 'x' => 83.6, 'y' => 140, 'width' => 112, 'height' => 12.7],
            ['page' => 23, 'x' => 60.32, 'y' => 111.48, 'width' => 58.56, 'height' => 10.58],

        ],
        'texts' => [
            ['page' => 18, 'text' => date('d-m-Y'), 'x' => 82.9, 'y' => 168, 'size' => 10],

        ]
    ]
];

//get the coordinate array for the current type
$coords = $coordinateArrays[$type] ?? $coordinateArrays[1];

//set up file paths
$typeNames = [
    1 => 'Neca',
    2 => 'Cumbria',
    3 => 'CheshireWarrington',
    4 => 'Devon',
    5 => 'GLA',
    6 => 'Cornwall'
];

$typeName = $typeNames[$type] ?? 'Neca';

// Determine the correct file type ID based on the paperwork type
$fileTypeMapping = [
    1 => 98,  // Neca -> Signed Neca Enrolment Paperwork
    2 => 99,  // Cumbria -> Signed Cumbria Enrolment Paperwork
    3 => 100, // CheshireWarrington -> Signed CheshireWarrington Enrolment Paperwork
    4 => 101, // Devon -> Signed Devon Enrolment Paperwork
    5 => 102,  // GLA -> Signed GLA Enrolment Paperwork
    6 => 104 // Cornwall -> Signed Cornwall Enrolment Paperwork
];

$fileType = $fileTypeMapping[$type] ?? 98; // Default to Neca if type not found

//sort filepaths out 
$sourcePath = FILEPATH . $doc->docName;
$signedPath = FILEPATH . '/signed_paperwork/' . $lid . '_Signed_' . $typeName . '_Paperwork' . '.pdf';

//apply Signatures and Text
$signatures = new SimpleSignatureList;
$texts = new SimpleTextList;

//add all signatures from the coordinate array
foreach ($coords['signatures'] as $sig) {
    $signatures->addSignature($learnerSignature, $sig['page'], $sig['x'], $sig['y'], $sig['width'], $sig['height']);
}

// Add all text from the coordinate array
foreach ($coords['texts'] as $txt) {
    $texts->addText($txt['text'], $txt['page'], $txt['x'], $txt['y'], $txt['size']);
}

// Process the PDF
simpleSign($sourcePath, $signedPath, $signatures->signatures);
simpleText($signedPath, $signedPath, $texts->texts, true);

//update Database
$fileName = '/signed_paperwork/' . $lid . '_Signed_' . $typeName . '_Paperwork' . '.pdf';

$courseID = $scdb->get_var("SELECT courseID FROM learner_courses WHERE ID = '" . $learnerCourseID . "'");
$courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "'");

$inserted = $scdb->insert(
    'learner_docs',
    [
        'leadID' => $lid,
        'docName' => $fileName,
        'displayName' => $typeName . ' Signed Paperwork ' . $courseName,
        'fileType' => $fileType,
        'learnerSigned' => 1
    ]
);

//update esign details

$update = simpleUpdate(
    'esign_details',
    ['signedDate' => date('Y-m-d H:i:s')],
    ['docID' => $docID]
);



$learnerSignedDocID = $scdb->getInsert_Id();

// Update learner status to 16
$scdb->query("UPDATE leads SET status = 16 WHERE ID = '" . $lid . "'");

//redirect to next step esign certificate
header('Location: esignCertificateNew.php?docID=' . $learnerSignedDocID);
