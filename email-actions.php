<?php
include 'load.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');


function emailTemplateInsert($templateName, $design, $html, $isUnlayer = 1)
{
    global $scdb;

    $insertArray = [
        'templateName' => $templateName,
        'designJSON' => $design,
        'htmlContent' => $html,
        'isUnlayer' => $isUnlayer
    ];

    $inserted = $scdb->insert('emailTemplates', $insertArray);

    if (!$inserted) {
        throw new Exception("Failed to insert template: " . $scdb->last_error);
    }

    $newID = $scdb->getInsert_Id();

    return (object)[
        "ID" => $newID,
        "message" => "Email template created successfully"
    ];
}

function emailTemplateUpdate($ID, $templateName = null, $design = null, $html = null)
{
    global $scdb;

    try {
        // Verify template exists and get its type
        $template = $scdb->get_row("SELECT * FROM emailTemplates WHERE ID = '$ID'");
        if (!$template) {
            throw new Exception("Template not found");
        }

        // Build update array based on what's provided
        $updateArray = [];
        if ($templateName) {
            $updateArray['templateName'] = $scdb->escape($templateName);
        }
        if ($design) {
            $updateArray['designJSON'] = $scdb->escape($design);
        }
        if ($html) {
            $updateArray['htmlContent'] = $scdb->escape($html);
        }
        $updateArray['updatedAt'] = 'NOW()';

        // Only update if we have changes
        if (!empty($updateArray)) {
            $updateStr = implode(', ', array_map(
                function ($key, $value) {
                    return "$key = " . ($value === 'NOW()' ? $value : "'$value'");
                },
                array_keys($updateArray),
                $updateArray
            ));

            $query = $scdb->query("
                UPDATE emailTemplates 
                SET $updateStr
                WHERE ID = '$ID'
            ");

            if ($query === false) {
                throw new Exception("Failed to update template");
            }
        }

        return (object)[
            "ID" => $ID,
            "message" => "Email template updated successfully"
        ];
    } catch (Exception $e) {
        throw new Exception("Update failed: " . $e->getMessage());
    }
}

function emailTemplateDelete($ID)
{
    global $scdb;

    // First check if template exists
    $template = $scdb->get_row("SELECT templateName FROM emailTemplates WHERE ID = '$ID'");

    if (!$template) {
        throw new Exception("Template not found");
    }

    // Delete the template
    $deleted = $scdb->query("DELETE FROM emailTemplates WHERE ID = '$ID'");

    if ($deleted === false) {
        throw new Exception("Failed to delete template: " . $scdb->last_error);
    }

    return (object)[
        "ID" => $ID,
        "message" => "Template deleted successfully"
    ];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'save':
            try {
                $name = isset($_POST['name']) ? trim($_POST['name']) : '';
                $design = isset($_POST['design']) ? $_POST['design'] : '';
                $html = isset($_POST['html']) ? $_POST['html'] : '';
                $isUnlayer = isset($_POST['isUnlayer']) ? (int)$_POST['isUnlayer'] : 1;

                if (empty($name)) {
                    throw new Exception("Template name is required");
                }

                if (empty($design) && empty($html)) {
                    throw new Exception("Template content is required");
                }

                // Log the incoming data
                error_log("Saving template: " . json_encode([
                    'name' => $name,
                    'designLength' => strlen($design),
                    'htmlLength' => strlen($html),
                    'isUnlayer' => $isUnlayer
                ]));

                $result = emailTemplateInsert($name, $design, $html, $isUnlayer);
                echo json_encode(['success' => true, 'ID' => $result->ID]);
            } catch (Exception $e) {
                error_log("Template save error: " . $e->getMessage());
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            break;

        case 'load':
            try {
                $id = $_POST['id'] ?? 0;
                $template = $scdb->get_row("SELECT * FROM emailTemplates WHERE ID = '$id'");

                if ($template) {
                    $response = [
                        'success' => true,
                        'templateName' => $template->templateName,
                        'isUnlayer' => (int)$template->isUnlayer
                    ];

                    if ($template->isUnlayer) {
                        $design = json_decode($template->designJSON);
                        if (json_last_error() !== JSON_ERROR_NONE) {
                            throw new Exception("Invalid JSON in template");
                        }
                        $response['design'] = $design;
                    }

                    $response['html'] = $template->htmlContent;

                    echo json_encode($response);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Template not found']);
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            break;
        case 'list':
            try {
                //check if we only want unlayer templates
                $unlayerOnly = isset($_POST['unlayerOnly']) && $_POST['unlayerOnly'] === 'true';

                //build the query based on whether we want all templates or just unlayer ones
                $query = "SELECT ID, templateName, createdAt, isUnlayer, htmlContent 
                             FROM emailTemplates";

                if ($unlayerOnly) {
                    $query .= " WHERE isUnlayer = 1";
                }

                $query .= " ORDER BY createdAt DESC";

                $templates = $scdb->get_results($query);

                echo json_encode([
                    'success' => true,
                    'templates' => $templates ? $templates : []
                ]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            break;

        case 'update':
            try {
                $id = $_POST['id'] ?? 0;
                $name = $_POST['name'] ?? '';
                $design = $_POST['design'] ?? '';
                $html = $_POST['html'] ?? '';
                $isUnlayer = isset($_POST['isUnlayer']) ? (int)$_POST['isUnlayer'] : 1;

                // Validate inputs
                if (!$id) {
                    throw new Exception("Missing template ID");
                }

                // For Unlayer templates, validate JSON
                if ($isUnlayer) {
                    if (empty($design)) {
                        throw new Exception("Design content is required for Unlayer templates");
                    }
                    json_decode($design);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        throw new Exception("Invalid design JSON: " . json_last_error_msg());
                    }
                } else {
                    // For HTML templates, validate HTML content
                    if (empty($html)) {
                        throw new Exception("HTML content is required");
                    }
                }

                $result = emailTemplateUpdate($id, $name, $design, $html);
                echo json_encode([
                    'success' => true,
                    'message' => $result->message
                ]);
            } catch (Exception $e) {
                error_log("Template update error: " . $e->getMessage());
                echo json_encode([
                    'success' => false,
                    'error' => $e->getMessage()
                ]);
            }
            break;


        case 'delete':
            try {
                $id = $_POST['id'] ?? 0;

                if (!$id) {
                    throw new Exception("No template ID provided");
                }

                $result = emailTemplateDelete($id);
                echo json_encode([
                    'success' => true,
                    'message' => $result->message
                ]);
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'error' => $e->getMessage()
                ]);
            }
            break;
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}


if ($_POST['action'] === 'get_template_preview') {
    $templateId = $_POST['templateId'];

    $template = $scdb->get_row("SELECT htmlContent FROM emailTemplates WHERE ID = '$templateId'", ARRAY_A);

    if ($template) {
        echo json_encode([
            'success' => true,
            'htmlContent' => $template['htmlContent']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Template not found'
        ]);
    }
    exit;
}
