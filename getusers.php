<?php
// Load service account JSON
$serviceAccount = json_decode(file_get_contents("groovon-signup-firebase-adminsdk-fbsvc-c1e5381d2e.json"), true);
//$serviceAccount = json_decode(file_get_contents(__DIR__ . 
//"/groovon-signup-firebase-adminsdk-fbsvc-c1e5381d2e.json"), true);


$header = ['alg' => 'RS256', 'typ' => 'JWT'];
$iat = time();
$exp = $iat + 3600; // valid 1 hour
$claim = [
    'iss' => $serviceAccount['client_email'],
    'scope' => 'https://www.googleapis.com/auth/identitytoolkit https://www.googleapis.com/auth/userinfo.email',
    'aud' => 'https://oauth2.googleapis.com/token',
    'exp' => $exp,
    'iat' => $iat
];

// Encode base64url
function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

// Create JWT
$jwtHeader = base64url_encode(json_encode($header));
$jwtClaim = base64url_encode(json_encode($claim));
$signatureInput = $jwtHeader . "." . $jwtClaim;

// Sign with private key
$privateKey = openssl_pkey_get_private($serviceAccount['private_key']);
openssl_sign($signatureInput, $signature, $privateKey, 'sha256WithRSAEncryption');
$jwtSignature = base64url_encode($signature);

$jwt = $jwtHeader . "." . $jwtClaim . "." . $jwtSignature;

//var_dump($serviceAccount['client_email']);
//var_dump($serviceAccount['private_key']);

// Exchange JWT for access token
$ch = curl_init("https://oauth2.googleapis.com/token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
    'assertion' => $jwt
]));
$response = json_decode(curl_exec($ch), true);
curl_close($ch);

$accessToken = $response['access_token'] ?? null;

if (!$accessToken) {
    die("Failed to get access token: " . json_encode($response));
}

// Now call Firebase to list users
$url = "https://identitytoolkit.googleapis.com/v1/projects/{$serviceAccount['project_id']}/accounts:batchGet";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken"
]);
$result = json_decode(curl_exec($ch), true);
//$result = curl_exec($ch);
curl_close($ch);

// Display user emails
if (!empty($result['users'])) {
    //foreach ($result['users'] as $user) {
    //    echo $user['email'] . "<br>";
    //}
    //print_r($result);
    echo json_encode($result);
} else {
    echo "No users found or error: " . json_encode($result);
}
