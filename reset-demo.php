<?php
include 'load.php';
$_SESSION['currentPreset'] = null;
$imgPrefix = $scdb->query("UPDATE admin_options SET optionValue = 'magn8' WHERE optionID = 4;");
$companyName = $scdb->query("UPDATE admin_options SET optionValue = 'Magn8' WHERE optionID = 5;");
$fromEmail = $scdb->query("UPDATE admin_options SET optionValue = 'gary@magn8.co.uk' WHERE optionName = 'fromEmail';");
$phone = $scdb->query("UPDATE admin_options SET optionValue = '07518847383' WHERE optionName = 'phone';");
$headerColour = $scdb->query("UPDATE admin_options SET optionValue = '#4EC4E0' WHERE optionID = 6;");
$secondaryColour = $scdb->query("UPDATE admin_options SET optionValue = '#44A5BF' WHERE optionID = 8;");
$textColour = $scdb->query("UPDATE admin_options SET optionValue = '#FFFFFF' WHERE optionID = 10;");
$topbarColour = $scdb->query("UPDATE admin_options SET optionValue = '#021327' WHERE optionID = 13;");
$topbarColour = $scdb->query("UPDATE admin_options SET optionValue = '#707070' WHERE optionName = 'sectionColour';");
$learnerTabInput = [
    (object) [
        "name" => "details",
        "value" => 1
    ],
    (object) [
        "name" => "inflight",
        "value" => 1
    ],
    (object) [
        "name" => "learning_plan",
        "value" => 1
    ],
    (object) [
        "name" => "learning_skills",
        "value" => 1
    ],
    (object) [
        "name" => "destination",
        "value" => 1
    ],
    (object) [
        "name" => "progressions",
        "value" => 1
    ],
    (object) [
        "name" => "emailcontact",
        "value" => 1
    ],
    (object) [
        "name" => "notes",
        "value" => 1
    ],
    (object) [
        "name" => "documents",
        "value" => 1
    ],
    (object) [
        "name" => "history",
        "value" => 1
    ],
    (object) [
        "name" => "skills_assessment",
        "value" => 1
    ],
    (object) [
        "name" => "delivery",
        "value" => 1
    ],
    (object) [
        "name" => "legacy",
        "value" => 1
    ],
    (object) [
        "name" => "claims",
        "value" => 1
    ]
];
$learnerTabs = serialize($learnerTabInput);
$learnerTabs = $scdb->query("UPDATE admin_options SET optionValue = '" . $learnerTabs . "' WHERE optionName = 'learnerTabs';");

$featuresTabInput = [
    (object) [
        "name" => "dashboard",
        "tabs" =>
        [
            (object) ["name" => "dashboard", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "Reports",
        "tabs" =>
        [
            (object) ["name" => "report-dashboard", "value" => 1],
            (object) ["name" => "all-ilr-learners-report", "value" => 1],
            (object) ["name" => "all-status-report", "value" => 1],
            (object) ["name" => "all-stage", "value" => 1],
            (object) ["name" => "all-source-report", "value" => 1],
            (object) ["name" => "coding-check-report", "value" => 1],
            (object) ["name" => "learner-report", "value" => 1],
            (object) ["name" => "course-booking-report", "value" => 1],
            (object) ["name" => "final-progression-report", "value" => 1],
            (object) ["name" => "absent-report", "value" => 1],
            (object) ["name" => "duplicate-report", "value" => 1],
            (object) ["name" => "attendance-report", "value" => 1],
            (object) ["name" => "document-report", "value" => 1],
            (object) ["name" => "rejection-report", "value" => 1],
            (object) ["name" => "course-rag-report", "value" => 1],
            (object) ["name" => "course-schedule-report", "value" => 1],
            (object) ["name" => "outstanding-ia-report", "value" => 1],
            (object) ["name" => "paperwork-tracking-report", "value" => 1],
            (object) ["name" => "processing-report", "value" => 1],
            (object) ["name" => "progressions-report", "value" => 1],
            (object) ["name" => "progression-check-report", "value" => 1],
            (object) ["name" => "enrolment-rejection-report", "value" => 1],
            (object) ["name" => "file-type-report", "value" => 1],
            (object) ["name" => "ncfe-registration-report", "value" => 1],
            (object) ["name" => "numbers-report", "value" => 1],
            (object) ["name" => "recruiter-check-report", "value" => 1],
            (object) ["name" => "recruitment-comms-report", "value" => 1],
            (object) ["name" => "refer-report", "value" => 1],
            (object) ["name" => "skills-bootcamps-datasheets-report", "value" => 1],
            (object) ["name" => "wmca-wraparound-template-report", "value" => 1],
            (object) ["name" => "validation-report", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "Funders",
        "tabs" =>
        [
            (object) ["name" => "funders", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "Courses",
        "tabs" =>
        [
            (object) ["name" => "our-courses", "value" => 1],
            (object) ["name" => "our-aims", "value" => 1],
            (object) ["name" => "all-aims", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "Commercial",
        "tabs" =>
        [
            (object) ["name" => "commercial-courses", "value" => 1],
            (object) ["name" => "commercial-aims", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "Prison",
        "tabs" =>
        [
            (object) ["name" => "prison-courses", "value" => 1],
            (object) ["name" => "prison-aims", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "Employers",
        "tabs" =>
        [
            (object) ["name" => "employers", "value" => 1],
            (object) ["name" => "job-board", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "Job Centres",
        "tabs" =>
        [
            (object) ["name" => "job-centres", "value" => 1],
            (object) ["name" => "prisons", "value" => 1],
            (object) ["name" => "other-contacts", "value" => 1],
            (object) ["name" => "referral-partners", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "Learners",
        "tabs" =>
        [
            (object) ["name" => "latest-learners", "value" => 1],
            (object) ["name" => "all-learners", "value" => 1],
            (object) ["name" => "upload-learner-csv", "value" => 1]
        ]
    ],
    (object)
    [
        "name" => "ILR",
        "tabs" =>
        [
            (object) ["name" => "prepare-for-ilr", "value" => 1],
            (object) ["name" => "learners-on-ilr", "value" => 1],
            (object) ["name" => "remove-from-ilr", "value" => 1],
            (object) ["name" => "removed-from-ilr", "value" => 1],
            (object) ["name" => "ilr-downloads", "value" => 1]
        ]
    ],
    (object) [
        "name" => "Bookings",
        "tabs" =>
        [
            (object) ["name" => "booking-calendar", "value" => isset($_POST['booking-calendar']) ? 1 : 0],
            (object) ["name" => "past-bookings", "value" => isset($_POST['past-bookings']) ? 1 : 0]
        ]
    ],
    (object) [
        "name" => "Marketing",
        "tabs" =>
        [
            (object) ["name" => "view-sources", "value" => isset($_POST['view-sources']) ? 1 : 0],
            (object) ["name" => "marketing-spend", "value" => isset($_POST['marketing-spend']) ? 1 : 0],
            (object) ["name" => "marketing-performance", "value" => isset($_POST['marketing-performance']) ? 1 : 0],
            (object) ["name" => "new-web-leads-report", "value" => isset($_POST['new-web-leads-report']) ? 1 : 0]
        ]
    ],
    (object)
    [
        "name" => "Tools",
        "tabs" =>
        [
            (object) ["name" => "view-users", "value" => 1],
            (object) ["name" => "view-accounts", "value" => 1],
            (object) ["name" => "recruiting", "value" => 1],
            (object) ["name" => "system-status", "value" => 1],
            (object) ["name" => "learner-course-status", "value" => 1],
            (object) ["name" => "compliance-status", "value" => 1],
            (object) ["name" => "eoi-settings", "value" => 1],
            (object) ["name" => "message-centre", "value" => 1],
            (object) ["name" => "venues", "value" => 1],
            (object) ["name" => "system-settings", "value" => 1],
            (object) ["name" => "support", "value" => 1]
        ]
    ]
];

$features = serialize($featuresTabInput);
$features = $scdb->query("UPDATE admin_options SET optionValue = '" . $features . "' WHERE optionName = 'featureTabs';");

header('Location: edit-demo.php');
