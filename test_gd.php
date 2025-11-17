<?php
// Test image processing capabilities
echo "Testing PHP GD Image Processing\n";
echo "================================\n\n";

// Check GD extension
if (extension_loaded('gd')) {
    echo "✓ GD extension is loaded\n";
} else {
    echo "✗ GD extension is NOT loaded\n";
    exit(1);
}

// Check GD functions
$functions = ['imagecreatetruecolor', 'imagecolorallocate', 'imagefill', 'imagecopy', 'imagejpeg', 'imagecreatefromstring'];
foreach ($functions as $func) {
    if (function_exists($func)) {
        echo "✓ $func is available\n";
    } else {
        echo "✗ $func is NOT available\n";
    }
}

// Test creating a simple image
echo "\nTesting image creation...\n";
$testImage = imagecreatetruecolor(100, 100);
if ($testImage) {
    echo "✓ Successfully created test image\n";
    
    // Fill with white
    $white = imagecolorallocate($testImage, 255, 255, 255);
    imagefill($testImage, 0, 0, $white);
    echo "✓ Successfully filled with white background\n";
    
    // Try to save as JPEG
    $tempPath = __DIR__ . '/test_output.jpg';
    if (imagejpeg($testImage, $tempPath, 95)) {
        echo "✓ Successfully saved JPEG to: $tempPath\n";
        echo "✓ File size: " . filesize($tempPath) . " bytes\n";
        
        // Clean up
        unlink($tempPath);
        echo "✓ Cleaned up test file\n";
    } else {
        echo "✗ Failed to save JPEG\n";
    }
    
    imagedestroy($testImage);
    echo "✓ Cleaned up memory\n";
} else {
    echo "✗ Failed to create test image\n";
}

echo "\nTest completed!\n";
?>
