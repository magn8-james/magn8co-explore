<?php
/*
 * EOI Form Index - Redirects to EOI Templater
 */

include "../../load_api";

// Check if a lead source ID is provided
if (isset($_GET['ls']) && intval($_GET['ls']) > 0) {
    // Redirect to templater with the lead source ID
    header('Location: eoi-templater.php?ls=' . intval($_GET['ls']));
    exit;
} else {
    // No lead source provided, show error
    echo '<div style="text-align: center; margin-top: 50px;">';
    echo '<h2>Error: Invalid Form Link</h2>';
    echo '<p>This form link is invalid or missing required information.</p>';
    echo '</div>';
    exit;
}
