<?php
session_start();
require 'config.php';

if (!isset($_GET['code'])) {
    die("Google login failed.");
}

/* Exchange code for token */
$token_url = "https://oauth2.googleapis.com/token";
$data = [
    'code' => $_GET['code'],
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'grant_type' => 'authorization_code'
];

$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded",
        'content' => http_build_query($data)
    ]
];

$response = json_decode(file_get_contents($token_url, false, stream_context_create($options)), true);

if (!isset($response['access_token'])) {
    die("Token error");
}

/* Fetch user info */
$userinfo = json_decode(file_get_contents(
    "https://www.googleapis.com/oauth2/v2/userinfo?access_token=" . $response['access_token']
), true);

$email = $userinfo['email'];
$name = $userinfo['name'];
$google_id = $userinfo['id'];
$picture = $userinfo['picture'];

/* Check if user exists */
$stmt = $conn->prepare("SELECT id FROM devotees WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    /* New user */
    $stmt = $conn->prepare(
        "INSERT INTO devotees (full_name, email, google_id, email_verified, account_status, profile_image)
         VALUES (?, ?, ?, 1, 'Active', ?)"
    );
    $stmt->bind_param("ssss", $name, $email, $google_id, $picture);
    $stmt->execute();
    $user_id = $stmt->insert_id;
} else {
    $user = $res->fetch_assoc();
    $user_id = $user['id'];
}

/* Login session */
$_SESSION['user_id'] = $user_id;
$_SESSION['user_name'] = $name;
$_SESSION['user_email'] = $email;
$_SESSION['logged_in'] = true;

header("Location: darshan.php");
exit;
