<?php
include '../load_api.php';

// Debug function
function debug($data, $label = '')
{
    echo "<div style='margin: 10px; padding: 10px; border: 1px solid #ccc; background: #f5f5f5;'>";
    echo "<h3>Debug: $label</h3>";
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    echo "</div>";
}

// Function to fetch form details
function get_form_details($form_id)
{
    $ch = curl_init();
    $url = 'https://www.netcomtraining.co.uk/wp-json/gf/v2/forms/' . $form_id;

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_USERPWD, 'ck_8818e3c0c8e2dab0731193cb7d2058d423c3520a:cs_60f6f20b2f8799b195e5965bd2f0721242aa7769');

    $result = curl_exec($ch);

    // Debug curl errors if any
    if (curl_errno($ch)) {
        echo 'Curl Error for form details:' . curl_error($ch);
        return [];
    }

    $info = curl_getinfo($ch);
    debug($info, 'CURL Info for form details');

    $form = json_decode($result, true);
    curl_close($ch);
    return $form;
}

// Function to fetch recent entries specifically for Form 2
function get_form2_entries()
{
    $ch = curl_init();
    $url = 'https://www.netcomtraining.co.uk/wp-json/gf/v2/entries?form_ids=2&paging[page_size]=2000';

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_USERPWD, 'ck_8818e3c0c8e2dab0731193cb7d2058d423c3520a:cs_60f6f20b2f8799b195e5965bd2f0721242aa7769');

    $result = curl_exec($ch);

    // Debug curl errors if any
    if (curl_errno($ch)) {
        echo 'Curl Error for entries:' . curl_error($ch);
        return [];
    }

    $info = curl_getinfo($ch);
    debug($info, 'CURL Info for entries');

    $entries = json_decode($result, true);
    curl_close($ch);

    // Debug the raw API response
    debug($entries, 'Raw API Response for Form 2 Entries');

    return $entries['entries'] ?? [];
}

// Fetch form details for Form 2 only
$form_details = get_form_details(2);
debug($form_details, 'Form 2 Details');

// Map form fields
$form_fields = [];
if (isset($form_details['fields'])) {
    foreach ($form_details['fields'] as $field) {
        $form_fields[$field['id']] = $field['label'];
    }
}

// Fetch entries for Form 2 only
$entries = get_form2_entries();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form 2 Details and Entries (Debug Version)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .debug-info {
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        th,
        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .entry {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Form 2 Structure and Entries (Debug Version)</h1>

        <h2>Form Fields</h2>
        <table>
            <thead>
                <tr>
                    <th>Field ID</th>
                    <th>Label</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($form_fields as $id => $label): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($id); ?></td>
                        <td><?php echo htmlspecialchars($label); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Recent Entries</h2>
        <?php if (!empty($entries)): ?>
            <?php foreach ($entries as $entry): ?>
                <div class="entry">
                    <h3>Entry ID: <?php echo htmlspecialchars($entry['id']); ?></h3>
                    <?php foreach ($entry as $key => $value): ?>
                        <?php if (!is_array($value)): ?>
                            <p>
                                <strong><?php echo htmlspecialchars($key); ?>:</strong>
                                <?php echo htmlspecialchars($value); ?>
                                <?php if (isset($form_fields[$key])): ?>
                                    <em>(<?php echo htmlspecialchars($form_fields[$key]); ?>)</em>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No entries found for Form 2</p>
        <?php endif; ?>
    </div>
</body>

</html>