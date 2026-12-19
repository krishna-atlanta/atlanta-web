<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('convert_to_webp')) {

    function convert_to_webp($source_path, $destination_path, $quality = 75)
    {
        if (!extension_loaded('gd')) {
            return 'GD extension not enabled';
        }

        if (!function_exists('imagecreatefrompng')) {
            return 'GD PNG support missing';
        }

        if (!file_exists($source_path)) {
            return 'Source file not found';
        }

        $info = getimagesize($source_path);
        if (!$info) {
            return 'Invalid image';
        }

        switch ($info['mime']) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($source_path);
                break;

            case 'image/png':
                $image = imagecreatefrompng($source_path);
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);
                break;

            case 'image/gif':
                $image = imagecreatefromgif($source_path);
                break;

            default:
                return 'Unsupported format';
        }

        if (!function_exists('imagewebp')) {
            return 'WebP not supported in GD';
        }

        imagewebp($image, $destination_path, $quality);
        imagedestroy($image);

        return true;
    }
}
