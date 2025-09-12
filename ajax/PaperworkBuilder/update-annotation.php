<?php
include '../../load.php';
header('Content-Type: application/json');

try {
    if (!isset($_POST['id'])) {
        throw new Exception('Annotation ID is required');
    }

    $annotationId = (int)$_POST['id'];
    $x = (float)$_POST['x'];
    $y = (float)$_POST['y'];
    $width = (float)$_POST['width'];
    $height = (float)$_POST['height'];

    $query = "UPDATE annotations 
              SET xCoord = $x,
                  yCoord = $y,
                  boxWidth = $width,
                  boxHeight = $height
              WHERE id = $annotationId";

    $result = $scdb->query($query);

    if ($result === false) {
        throw new Exception('Failed to update annotation: ' . $scdb->last_error);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Annotation updated successfully'
    ]);
} catch (Exception $e) {
    error_log('Error in update-annotation.php: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
