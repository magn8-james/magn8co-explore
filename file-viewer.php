<?php
include "load_api.php";

$validDirectories = [
    "/home/magn8co/files/launch"
];

$code = isset($_GET["id"]) ? addslashes($_GET["id"]) : 0;

if (!ctype_alnum($code)) {
    fileViewerRedirect();
    return;
}

$pointer = $scdb->get_row("SELECT filepath, generatedAt FROM file_viewer WHERE code = '" . $code . "';");

// Handle legacy error messages in database
if ($pointer->filepath == "error_not_supported" || $pointer->filepath == "error_mismatched_type") {
    echo "This file is no longer available.";
    exit;
}

if (
    $pointer
    && (time() - $pointer->generatedAt < 86400)
    && file_exists(FILEPATH . $pointer->filepath)
    && fileViewerValidateDirectory($validDirectories, FILEPATH . $pointer->filepath)
    ) {

    // Get file extension
    $fileExtension = strtolower(pathinfo($pointer->filepath, PATHINFO_EXTENSION));
    $filename = basename($pointer->filepath);

    // Define MIME types and whether they should be displayed inline or downloaded
    $mimeConfig = [
        // Images - display inline
        'jpg' => ['mime' => 'image/jpeg', 'inline' => true],
        'jpeg' => ['mime' => 'image/jpeg', 'inline' => true],
        'png' => ['mime' => 'image/png', 'inline' => true],
        'gif' => ['mime' => 'image/gif', 'inline' => true],
        'webp' => ['mime' => 'image/webp', 'inline' => true],
        'svg' => ['mime' => 'image/svg+xml', 'inline' => true],
        'bmp' => ['mime' => 'image/bmp', 'inline' => true],
        'ico' => ['mime' => 'image/x-icon', 'inline' => true],

        // Documents - display inline
        'pdf' => ['mime' => 'application/pdf', 'inline' => true],
        'txt' => ['mime' => 'text/plain', 'inline' => true],
        'html' => ['mime' => 'text/html', 'inline' => true],
        'htm' => ['mime' => 'text/html', 'inline' => true],
        'css' => ['mime' => 'text/css', 'inline' => true],
        'js' => ['mime' => 'application/javascript', 'inline' => true],
        'json' => ['mime' => 'application/json', 'inline' => true],
        'xml' => ['mime' => 'application/xml', 'inline' => true],

        // Video - display inline
        'mp4' => ['mime' => 'video/mp4', 'inline' => true],
        'webm' => ['mime' => 'video/webm', 'inline' => true],
        'ogg' => ['mime' => 'video/ogg', 'inline' => true],
        'avi' => ['mime' => 'video/x-msvideo', 'inline' => true],
        'mov' => ['mime' => 'video/quicktime', 'inline' => true],

        // Audio - display inline
        'mp3' => ['mime' => 'audio/mpeg', 'inline' => true],
        'wav' => ['mime' => 'audio/wav', 'inline' => true],
        'ogg' => ['mime' => 'audio/ogg', 'inline' => true],
        'flac' => ['mime' => 'audio/flac', 'inline' => true],

        // Office documents - force download (browsers handle these inconsistently)
        'doc' => ['mime' => 'application/msword', 'inline' => false],
        'docx' => ['mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'inline' => false],
        'xls' => ['mime' => 'application/vnd.ms-excel', 'inline' => false],
        'xlsx' => ['mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'inline' => false],
        'ppt' => ['mime' => 'application/vnd.ms-powerpoint', 'inline' => false],
        'pptx' => ['mime' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 'inline' => false],

        // Archives - force download
        'zip' => ['mime' => 'application/zip', 'inline' => false],
        'rar' => ['mime' => 'application/vnd.rar', 'inline' => false],
        '7z' => ['mime' => 'application/x-7z-compressed', 'inline' => false],
        'tar' => ['mime' => 'application/x-tar', 'inline' => false],
        'gz' => ['mime' => 'application/gzip', 'inline' => false],

        // Executables - force download
        'exe' => ['mime' => 'application/vnd.microsoft.portable-executable', 'inline' => false],
        'msi' => ['mime' => 'application/x-msdownload', 'inline' => false],
        'dmg' => ['mime' => 'application/x-apple-diskimage', 'inline' => false],
        'deb' => ['mime' => 'application/vnd.debian.binary-package', 'inline' => false],
        'rpm' => ['mime' => 'application/x-redhat-package-manager', 'inline' => false],
    ];

    // Determine MIME type and display mode
    if (isset($mimeConfig[$fileExtension])) {
        $fileType = $mimeConfig[$fileExtension]['mime'];
        $displayInline = $mimeConfig[$fileExtension]['inline'];
    } else {
        // Fallback to finfo detection for unknown extensions
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $detectedType = finfo_file($finfo, FILEPATH . $pointer->filepath);
        finfo_close($finfo);

        if ($detectedType && $detectedType !== 'application/octet-stream') {
            $fileType = $detectedType;
            // For unknown types detected by finfo, be conservative and download
            $displayInline = false;
        } else {
            // Complete fallback - force download
            $fileType = 'application/octet-stream';
            $displayInline = false;
        }
    }

    // Clean any previous output
    while (ob_get_level()) {
        ob_end_clean();
    }

    // Set appropriate headers
    header("Content-Description: File Transfer");
    header("Content-Type: " . $fileType);

    if ($displayInline) {
        header("Content-Disposition: inline; filename=\"" . $filename . "\"");
    } else {
        header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
    }

    header("Content-Transfer-Encoding: binary");
    header("Expires: 0");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("Pragma: public");
    header("Content-Length: " . filesize(FILEPATH . $pointer->filepath));

    // Additional security headers
    header("X-Content-Type-Options: nosniff");

    // For inline display of potentially dangerous file types, add sandbox
    if ($displayInline && in_array($fileExtension, ['html', 'htm', 'svg'])) {
        header("Content-Security-Policy: sandbox");
    }

    ob_clean();
    flush();

    // Serve the file
    readfile(FILEPATH . $pointer->filepath);
} else {
    fileViewerRedirect();
    return;
}
