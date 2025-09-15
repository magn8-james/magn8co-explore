<?php
include 'load.php';
header('Content-Type: application/json');

// Required FPDI includes
require_once(PATH . '/vendor/setasign/fpdf/fpdf.php');
require_once(PATH . '/vendor/setasign/fpdi/src/autoload.php');

use setasign\Fpdi\Fpdi;

// Enhanced logging function with better formatting
function logPdfGeneration($message, $data = null)
{
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/pdf_generation.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[{$timestamp}] {$message}";

    if ($data !== null) {
        if (is_array($data) || is_object($data)) {
            $logMessage .= "\nData: " . print_r($data, true);
        } else {
            $logMessage .= "\nData: " . $data;
        }
    }

    $logMessage .= "\n" . str_repeat('-', 80) . "\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// Simple text class for storing text entries
class TextEntry
{
    public $text;
    public $page;
    public $xOffset;
    public $yOffset;
    public $boxWidth;
    public $boxHeight;

    public function __construct($text, $page, $xOffset, $yOffset, $boxWidth = 100, $boxHeight = 20)
    {
        $this->text = $text;
        $this->page = $page;
        $this->xOffset = $xOffset;
        $this->yOffset = $yOffset;
        $this->boxWidth = $boxWidth;
        $this->boxHeight = $boxHeight;
    }
}

// Text collection class
class TextCollection
{
    public $texts = [];

    public function addText($text, $page, $xOffset, $yOffset, $boxWidth = 100, $boxHeight = 20)
    {
        $this->texts[] = new TextEntry($text, $page, $xOffset, $yOffset, $boxWidth, $boxHeight);
        return $this;
    }
}

// Improved PDF generation class
class PDFGenerator
{
    private $debug = false;

    public function __construct($debug = false)
    {
        $this->debug = $debug;
    }

    private function logDebug($message, $data = null)
    {
        if (!$this->debug) return;
        logPdfGeneration($message, $data);
    }

    public function generate($sourcePath, $outputPath, $texts = [])
    {
        try {
            $this->logDebug("Starting PDF generation", [
                'sourcePath' => $sourcePath,
                'outputPath' => $outputPath,
                'textsCount' => count($texts)
            ]);

            // Make sure output directory exists
            $outputDir = dirname($outputPath);
            if (!is_dir($outputDir)) {
                if (!mkdir($outputDir, 0755, true)) {
                    $this->logDebug("Failed to create output directory", $outputDir);
                    throw new Exception("Failed to create output directory: " . $outputDir);
                }
            }

            // First copy the source file to the destination
            if (!copy($sourcePath, $outputPath)) {
                $this->logDebug("Failed to copy source file", [
                    'from' => $sourcePath,
                    'to' => $outputPath,
                    'error' => error_get_last()
                ]);
                throw new Exception("Failed to copy source file to output location");
            }

            $this->logDebug("Source file copied successfully");

            // Now add the text to the PDF
            $this->addTextToPdf($outputPath, $texts);

            return basename($outputPath);
        } catch (Exception $e) {
            $this->logDebug("Error in generate method", [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    private function addTextToPdf($pdfPath, $texts)
    {
        try {
            // Initialize FPDI
            $pdf = new Fpdi();

            // Get page count from the existing PDF
            $pageCount = $pdf->setSourceFile($pdfPath);
            $this->logDebug("PDF loaded with page count", $pageCount);

            // Set font and size
            $fontSize = 10;
            $pdf->SetFont('Helvetica', '', $fontSize);

            // Process each page
            for ($pageNum = 1; $pageNum <= $pageCount; $pageNum++) {
                // Import the page
                $tplIdx = $pdf->importPage($pageNum);
                $pdf->AddPage();

                // Get page dimensions
                $size = $pdf->getTemplateSize($tplIdx);
                $pageWidth = $size['width'];
                $pageHeight = $size['height'];

                // Use the template
                $pdf->useTemplate($tplIdx);

                $this->logDebug("Processing page", [
                    'pageNumber' => $pageNum,
                    'width' => $pageWidth,
                    'height' => $pageHeight
                ]);

                // Process each text element for this page
                foreach ($texts as $text) {
                    if ($text->page == $pageNum) {
                        // Use coordinates directly from the annotation
                        // The y coordinate has already been flipped in the saveAnnotation function
                        $xPosition = $text->xOffset;
                        $yPosition = $text->yOffset;

                        // Center text within the box
                        $textWidth = $pdf->GetStringWidth($text->text);
                        $xPosition = $xPosition + ($text->boxWidth / 2) - ($textWidth / 2);

                        // Add a small adjustment for baseline alignment
                        $yPosition = $yPosition + ($text->boxHeight / 2) + ($fontSize / 4);

                        $this->logDebug("Placing text", [
                            'text' => $text->text,
                            'page' => $pageNum,
                            'position' => "x=$xPosition, y=$yPosition",
                            'original' => "x={$text->xOffset}, y={$text->yOffset}, w={$text->boxWidth}, h={$text->boxHeight}",
                            'pageHeight' => $pageHeight
                        ]);

                        // Set position and write text
                        $pdf->SetXY($xPosition, $yPosition);
                        $pdf->Write(0, $text->text);
                    }
                }
            }

            // Output the PDF, overwriting the existing file
            $pdf->Output('F', $pdfPath);
            $this->logDebug("PDF saved successfully", $pdfPath);

            return true;
        } catch (Exception $e) {
            $this->logDebug("Error in addTextToPdf method", [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}

// Main process
try {
    // Get parameters from POST
    $pdfId = $_POST['pdfId'] ?? null;
    $filePath = $_POST['filePath'] ?? null;
    $leadId = $_POST['leadId'] ?? null;
    $debug = isset($_POST['debug']) && $_POST['debug'] === 'true';

    logPdfGeneration("Starting PDF generation with parameters", [
        'pdfId' => $pdfId,
        'filePath' => $filePath,
        'leadId' => $leadId
    ]);

    // Validate required parameters
    if (!$pdfId || !$filePath || !$leadId) {
        throw new Exception("Missing required parameters: pdfId, filePath, or leadId");
    }

    // Check if source file exists
    $fullSourcePath = PATH . '/' . $filePath;
    if (!file_exists($fullSourcePath)) {
        throw new Exception("Source PDF file not found at: " . $fullSourcePath);
    }
    logPdfGeneration("Source file found", $fullSourcePath);

    // Get annotations from database without using prepare
    $query = "SELECT a.*, pf.queryFunction, pf.fieldName 
             FROM annotations a 
             JOIN paperwork_fields pf ON a.paperworkFieldId = pf.ID 
             WHERE a.pdfId = '$pdfId'";

    $annotations = $scdb->get_results($query);

    if (!$annotations) {
        logPdfGeneration("No annotations found for PDF", $pdfId);
    } else {
        logPdfGeneration("Found annotations", count($annotations));
    }

    // Generate output path
    $timestamp = time();
    $outputPath = PATH . '/uploaded_docs/simulated_' . $timestamp . '_' . basename($filePath);
    logPdfGeneration("Output path set to", $outputPath);

    // Prepare texts
    $texts = new TextCollection();

    foreach ($annotations as $annotation) {
        try {
            // Remove PHP tags from function code
            $functionCode = trim($annotation->queryFunction);
            $functionCode = preg_replace('/<\?(php)?|\?>/i', '', $functionCode);

            logPdfGeneration("Processing function code", $functionCode);

            // Evaluate the function code
            eval($functionCode);

            // Get function name
            preg_match('/function\s+(\w+)/i', $functionCode, $matches);
            if (!empty($matches[1])) {
                $functionName = $matches[1];
                logPdfGeneration("Found function name", $functionName);

                // Call the function and get the text value
                $text = call_user_func($functionName, $leadId);
                logPdfGeneration("Function result", [
                    'function' => $functionName,
                    'result' => $text
                ]);

                if ($text) {
                    // Add text to our list with the proper coordinates
                    $texts->addText(
                        $text,
                        $annotation->pageNumber,
                        $annotation->xCoord,
                        $annotation->yCoord,
                        $annotation->boxWidth,
                        $annotation->boxHeight
                    );
                }
            }
        } catch (Exception $e) {
            logPdfGeneration("Error processing annotation", [
                'annotation' => $annotation,
                'error' => $e->getMessage()
            ]);
            continue;
        }
    }

    logPdfGeneration("Prepared texts for writing", $texts);

    // Generate the PDF
    $generator = new PDFGenerator($debug);
    $fileName = $generator->generate($fullSourcePath, $outputPath, $texts->texts);

    // Check if file exists
    if (!file_exists($outputPath)) {
        throw new Exception("Generated file not found at: " . $outputPath);
    }

    // Return success response
    echo json_encode([
        'success' => true,
        'downloadUrl' => 'download.php?file=simulated_' . $timestamp . '_' . basename($filePath)
    ]);
} catch (Exception $e) {
    logPdfGeneration("Error occurred", [
        'message' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
