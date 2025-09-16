<?php

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;
use Google\Auth\Credentials\ServiceAccountCredentials;

const statesArr = ['Name', 'email'];


if (!function_exists('saveImage')) {
    function saveImage($image, $width = null, $height = null, $dir)
    {
        $i = rand(100, 999); // Generate a unique image name
        $imageName = $i . time() . "-" . uniqid() . "." . 'png';
        // Create directory if it doesn't exist
        if (!Storage::disk('public')->exists($dir)) {
            Storage::disk('public')->makeDirectory($dir);
        }
        // Upload the image using putFile method
        $imagePath = $image->storeAs($dir, $imageName, 'public');
        // Resize the uploaded image if both width and height are provided
        if ($width && $height) {
            // Get the full path of the uploaded image
            $fullImagePath = storage_path('app/public/' . $imagePath);
            // Check if the image file exists and is readable
            if (is_readable($fullImagePath)) {
                // Resize the image
                Image::make($fullImagePath)->resize($width, $height)->save();
                Image::make($fullImagePath)->resize($width, $height, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize(); // Prevents upsizing the image beyond its original dimensions
                })->save();
                Image::make($fullImagePath)->save();
            } else {
                // Log or handle the error appropriately
                // For example: Log::error('Image not readable: ' . $fullImagePath);
            }
        }

        return 'storage' . '/' . $imagePath;
    }
}



if (!function_exists('getYoutubeVideoId')) {
    function getYoutubeVideoId($url)
    {
        // Define a regular expression pattern to match the video ID
        $pattern = '/(?<=v=|\/videos\/|embed\/|youtu.be\/|\/v\/|\/e\/|watch\?v=|\/embed\/)[^#\&\?]*/';
        // Use preg_match to find the video ID in the URL
        preg_match($pattern, $url, $matches);
        // Check if a match was found
        if (isset($matches[0])) {
            return $matches[0];
        } else {
            // If no match was found, return null or an error message
            return null;
        }
    }
}

if (!function_exists('genPassword')) {
    function genPassword($len)
    {
        $r = '';
        for ($i = 0; $i < $len; $i++) $r .= chr(rand(0, 25) + ord('A'));
        return $r;
    }
}


if (!function_exists('getValidityInDays')) {
    function getValidityInDays($validity)
    {
        $validity = strtolower(trim($validity));
        if (str_contains($validity, 'month')) {
            preg_match('/\d+/', $validity, $matches);
            $months = (int) $matches[0];
            return $months * 30; // Assuming 30 days per month
        }
        if (str_contains($validity, 'year')) {
            preg_match('/\d+/', $validity, $matches);
            $years = (int) $matches[0];
            return $years * 365; // Assuming 365 days per year
        }
        if (str_contains($validity, 'day')) {
            preg_match('/\d+/', $validity, $matches);
            return (int) $matches[0];
        }

        return 0; // default if format doesn't match
    }
}


 if (!function_exists('getAccessToken')) {
        function getAccessToken($serviceAccountFilePath) {
            $scopes = ['https://www.googleapis.com/auth/cloud-platform'];
            // Validate if the service account file exists
            if (!file_exists($serviceAccountFilePath)) {
                throw new Exception("Service account file not found: " . $serviceAccountFilePath);
            }
            // Create the credentials object
            $credentials = new ServiceAccountCredentials($scopes, $serviceAccountFilePath);
            $token = $credentials->fetchAuthToken();

            // Fetch the access token
            if (!isset($token['access_token'])) {
                throw new Exception("Failed to fetch access token.");
            }
            return $token['access_token'];
        }
    }

