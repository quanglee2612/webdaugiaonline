<?php
session_start();

// Load config (must copy config.php.example -> config.php and fill values)
if (!file_exists(__DIR__ . '/config.php')) {
    header('Location: login.php?err=oauth_config');
    exit;
}
require_once __DIR__ . '/config.php';

$client_id = isset($google_oauth['client_id']) ? $google_oauth['client_id'] : '';
$client_secret = isset($google_oauth['client_secret']) ? $google_oauth['client_secret'] : '';
$redirect_uri = isset($google_oauth['redirect_uri']) ? $google_oauth['redirect_uri'] : ( 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/google_callback.php');

// Verify we have a code and state
if (!isset($_GET['code'])) {
    header('Location: login.php?err=oauth');
    exit;
}

$code = $_GET['code'];
if (!isset($_GET['state']) || !isset($_SESSION['oauth2_state']) || $_GET['state'] !== $_SESSION['oauth2_state']) {
    // State mismatch - possible CSRF
    error_log('OAuth state mismatch. Received: ' . ($_GET['state'] ?? 'none'));
    header('Location: login.php?err=oauth');
    exit;
}
// Once used, clear state to avoid replay
unset($_SESSION['oauth2_state']);

// Exchange authorization code for tokens
$token_url = 'https://oauth2.googleapis.com/token';
$post_fields = http_build_query([
    'code' => $code,
    'client_id' => $client_id,
    'client_secret' => $client_secret,
    'redirect_uri' => $redirect_uri,
    'grant_type' => 'authorization_code'
]);

$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    error_log('Google token exchange error: ' . $err);
    header('Location: login.php?err=oauth');
    exit;
}

$token_data = json_decode($response, true);
if (!isset($token_data['access_token'])) {
    error_log('Google token response: ' . $response);
    header('Location: login.php?err=oauth');
    exit;
}

$access_token = $token_data['access_token'];

// Retrieve user info
$ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $access_token"]);
$userinfo_raw = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    error_log('Google userinfo error: ' . $err);
    header('Location: login.php?err=oauth');
    exit;
}

$userinfo = json_decode($userinfo_raw, true);
if (!isset($userinfo['email'])) {
    header('Location: login.php?err=oauth');
    exit;
}

// Connect to DB and create/find user
$db = mysqli_connect('localhost','root','','shop') or die('Error connecting to MySQL server.');
$email = mysqli_real_escape_string($db, $userinfo['email']);
$given_name = isset($userinfo['given_name']) ? mysqli_real_escape_string($db, $userinfo['given_name']) : '';
$family_name = isset($userinfo['family_name']) ? mysqli_real_escape_string($db, $userinfo['family_name']) : '';

// Try to find existing user by email
$sql = "SELECT * FROM user WHERE email = '$email' LIMIT 1";
$res = mysqli_query($db, $sql);
if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $_SESSION['userid'] = $row['UserID'];
    $_SESSION['username'] = $row['Username'];
    header('Location: index.php');
    exit;
}

// Create a username base from email
$username_base = preg_replace('/[^a-z0-9_]/', '', strtolower(strstr($email, '@', true)));
$username = $username_base;
$counter = 1;
while (true) {
    $check = mysqli_query($db, "SELECT UserID FROM user WHERE Username='$username' LIMIT 1");
    if ($check && mysqli_num_rows($check) == 0) break;
    $username = $username_base . $counter;
    $counter++;
}

// Password is random but required by schema
$random_password = bin2hex(random_bytes(8));
$hashed = password_hash($random_password, PASSWORD_BCRYPT);

$fName = $given_name;
$lName = $family_name;
$contact_no = 0;
$address = '';

$insert = "INSERT INTO user (Username, Password, Contact_No, Address, FName, LName, status, active, email) VALUES ('" .
    mysqli_real_escape_string($db, $username) . "', '" . mysqli_real_escape_string($db, $hashed) . "', $contact_no, '" .
    mysqli_real_escape_string($db, $address) . "', '" . mysqli_real_escape_string($db, $fName) . "', '" .
    mysqli_real_escape_string($db, $lName) . "', 1, NULL, '" . mysqli_real_escape_string($db, $email) . "')";

if (mysqli_query($db, $insert)) {
    $newid = mysqli_insert_id($db);
    $_SESSION['userid'] = $newid;
    $_SESSION['username'] = $username;
    header('Location: index.php');
    exit;
} else {
    error_log('DB insert user error: ' . mysqli_error($db));
    header('Location: login.php?err=oauth');
    exit;
}
