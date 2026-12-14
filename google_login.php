<?php
session_start();

require __DIR__ . '/config/google.php';

$_SESSION['google_state'] = bin2hex(random_bytes(32));
$_SESSION['google_verifier'] = bin2hex(random_bytes(32));

$challenge = rtrim(strtr(base64_encode(
    hash('sha256', $_SESSION['google_verifier'], true)
), '+/', '-_'), '=');

$params = [
    'client_id' => GOOGLE_CLIENT_ID,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'response_type' => 'code',
    'scope' => 'openid email profile',
    'state' => $_SESSION['google_state'],
    'code_challenge' => $challenge,
    'code_challenge_method' => 'S256',
    'prompt' => 'select_account'
];

header('Location: https://accounts.google.com/o/oauth2/v2/auth?' .
    http_build_query($params));
exit;