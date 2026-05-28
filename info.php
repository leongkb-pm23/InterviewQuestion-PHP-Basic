<?php
/**
 * This file checks the username from the form.
 * It sends back Verified or Error.
 */

// Only allow POST because the data comes from the form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Get the username and remove extra spaces.
$username = isset($_POST['username']) ? trim($_POST['username']) : '';

// If the username is abc, show Verified.
if ($username === 'abc') {
    echo 'Verified';
} else {
    // If not, show Error.
    echo 'Error';
}
