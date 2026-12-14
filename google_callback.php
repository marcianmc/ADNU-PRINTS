<?php
session_start();

require __DIR__ . '/config/google.php';
require __DIR__ . '/config/database.php';

function googleFail($reason = 'failed') {
    header('Location: login.php?google_error=' . $reason);
    exit;
}

function googleRequest($url, $data = null, $token = null) {
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    if ($data !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS,
            http_build_query($data));
    }

    if ($token !== null) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token
        ]);
    }

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $status !== 200) {
        throw new RuntimeException('Google request failed.');
    }

    return json_decode($response, true, 512, JSON_THROW_ON_ERROR);
}

try {
    $state = $_SESSION['google_state'] ?? '';
    $verifier = $_SESSION['google_verifier'] ?? '';

    unset($_SESSION['google_state'], $_SESSION['google_verifier']);

    if (
        !$state || !$verifier ||
        !isset($_GET['state'], $_GET['code']) ||
        !is_string($_GET['state']) ||
        !is_string($_GET['code']) ||
        !hash_equals($state, $_GET['state'])
    ) {
        googleFail();
    }

    $token = googleRequest(
        'https://oauth2.googleapis.com/token',
        [
            'code' => $_GET['code'],
            'client_id' => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri' => GOOGLE_REDIRECT_URI,
            'code_verifier' => $verifier,
            'grant_type' => 'authorization_code'
        ]
    );

    if (empty($token['access_token'])) {
        googleFail();
    }

    $profile = googleRequest(
        'https://openidconnect.googleapis.com/v1/userinfo',
        null,
        $token['access_token']
    );

    if (
        empty($profile['sub']) ||
        empty($profile['email']) ||
        ($profile['email_verified'] ?? false) !== true ||
        !filter_var($profile['email'], FILTER_VALIDATE_EMAIL)
    ) {
        googleFail();
    }

    $googleId = $profile['sub'];
    $email = strtolower(trim($profile['email']));
    $fullname = trim($profile['name'] ?? $email);

    $stmt = $conn->prepare(
        'SELECT id, fullname, role FROM users
         WHERE google_id = ? LIMIT 1'
    );

    $stmt->bind_param('s', $googleId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user) {
        $stmt = $conn->prepare(
            'SELECT id FROM users WHERE email = ? LIMIT 1'
        );

        $stmt->bind_param('s', $email);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($existing) {
            googleFail('existing');
        }

        $password = password_hash(
            bin2hex(random_bytes(32)),
            PASSWORD_DEFAULT
        );

        $role = 'student';

        $stmt = $conn->prepare(
            'INSERT INTO users
            (fullname, email, password, role, google_id)
            VALUES (?, ?, ?, ?, ?)'
        );

        $stmt->bind_param(
            'sssss',
            $fullname,
            $email,
            $password,
            $role,
            $googleId
        );

        if (!$stmt->execute()) {
            googleFail();
        }

        $user = [
            'id' => $conn->insert_id,
            'fullname' => $fullname,
            'role' => $role
        ];

        $stmt->close();
    }

    if ($user['role'] !== 'student') {
        googleFail();
    }

    session_regenerate_id(true);

    $_SESSION = [
        'user_id' => $user['id'],
        'fullname' => $user['fullname'],
        'role' => $user['role']
    ];

    header('Location: dashboard.php');
    exit;

} catch (Throwable $e) {
    error_log('Google authentication failed.');
    googleFail();
}