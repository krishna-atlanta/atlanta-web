<?php
// Get user's IP address
$ip = $_SERVER['REMOTE_ADDR'];

// Use ipinfo.io to get the user's country (replace with your actual API token)
$ipInfo = file_get_contents("https://ipinfo.io/{$ip}?token=07a5649436c2a1");
$ipData = json_decode($ipInfo, true);

// Check if the user's country is India
if ($ipData['country'] != 'IN') {
    // Redirect to an error page or show a message if not from India
    echo "Not Allowed";
    exit;
}

// If user is from India, proceed to load the website
echo "Welcome to our website!";
?>
