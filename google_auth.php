<?php
session_start();
// Load config (copy config.php.example -> config.php and fill values)
if (!file_exists(__DIR__ . '/config.php')) {
    // Friendly redirect so user can see instructions in register.php
    header('Location: login.php?err=oauth_config');
    exit;
}
require_once __DIR__ . '/config.php';

$client_id = isset($google_oauth['client_id']) ? $google_oauth['client_id'] : '';
$redirect_uri = isset($google_oauth['redirect_uri']) ? $google_oauth['redirect_uri'] : ( 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/google_callback.php');
$scope = isset($google_oauth['scope']) ? urlencode($google_oauth['scope']) : urlencode('email profile');

// Create and store state token to protect against CSRF
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['oauth2_state'])) {
    $_SESSION['oauth2_state'] = bin2hex(random_bytes(16));
}
$state = $_SESSION['oauth2_state'];

// Build the authorization URL
$params = http_build_query([
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
    'response_type' => 'code',
    'scope' => $scope,
    'access_type' => 'offline',
    'prompt' => 'select_account',
    'state' => $state
]);

$auth_url = "https://accounts.google.com/o/oauth2/v2/auth?$params";

header('Location: ' . $auth_url);
exit;
