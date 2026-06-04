<?php

namespace App\Services\AI\Image;

use Illuminate\Support\Facades\Storage;

class MockImageProvider implements ImageProviderInterface
{
    public function generate(array $payload): ImageGenerationResult
    {
        $disk = Storage::disk('public');
        $samplePath = 'mock/images/sample-thumbnail.png';

        if (!$disk->exists($samplePath)) {
            $disk->makeDirectory('mock/images');
            
            $width = 1280;
            $height = 720;
            $img = imagecreatetruecolor($width, $height);

            // Gradient background
            for ($y = 0; $y < $height; $y++) {
                $r = intval(30 + ($y / $height) * 40);
                $g = intval(20 + ($y / $height) * 30);
                $b = intval(80 + ($y / $height) * 60);
                $color = imagecolorallocate($img, $r, $g, $b);
                imageline($img, 0, $y, $width, $y, $color);
            }

            // Add text
            $white = imagecolorallocate($img, 255, 255, 255);
            $text = $payload['title'] ?? 'MoodTrack Studio';
            imagestring($img, 5, $width / 2 - 80, $height / 2 - 10, $text, $white);

            // Use output buffering to capture the image data
            ob_start();
            imagepng($img);
            $imageData = ob_get_clean();
            imagedestroy($img);

            $disk->put($samplePath, $imageData);
        }

        $size = $disk->size($samplePath);
        $generatedPath = 'thumbnail-generations/' . uniqid('thumb_') . '.png';
        
        $disk->makeDirectory('thumbnail-generations');

        if (!$disk->copy($samplePath, $generatedPath)) {
             throw new \Exception("Failed to copy mock thumbnail to: " . $generatedPath);
        }

        return new ImageGenerationResult(
            success: true,
            imagePath: $generatedPath,
            mimeType: 'image/png',
            size: $size,
            metadata: [
                'provider' => 'mock',
                'model' => 'mock-v1',
                'style' => $payload['style'] ?? 'default',
            ],
        );
    }
}
