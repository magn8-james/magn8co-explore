<?php
include('load.php');

if (isset($_POST['evidenceType'])) {
    $type = $_POST['evidenceType'];
    $results = [];

    if ($type == 'identification') {
        $results = $scdb->get_results("SELECT * FROM identification_proof_documents ORDER BY ID asc");
    } elseif ($type == 'address') {
        $results = $scdb->get_results("SELECT * FROM address_proof_documents ORDER BY ID asc");
    } elseif ($type == 'employment') {
        $results = $scdb->get_results("SELECT * FROM employment_proof_documents ORDER BY ID asc");
    } elseif ($type == 'benefits') {
        $results = $scdb->get_results("SELECT * FROM benefits_proof_documents ORDER BY ID asc");
    }

    foreach ($results as $row) {
        if ($row->active) {
            $icon = '<i class="fas fa-check-circle status-icon active" data-id="' . $row->ID . '" title="Deactivate Evidence Type"></i>';
        } else {
            $icon = '<i class="fas fa-ban status-icon inactive" data-id="' . $row->ID . '" title="Activate Evidence Type"></i>';
        }
        echo '<tr>
                <td>' . htmlspecialchars($row->type) . '</td>
                <td>' . $icon . '</td>
              </tr>';
    }
}
