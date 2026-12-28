<?php
header('Content-Type: application/json; charset=utf-8');

function respond($arr, $code = 200) {
    http_response_code($code);
    echo json_encode($arr, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$trackingNumber = trim($_POST['tracking_number'] ?? '');
$trackingNumber = preg_replace('/[^a-zA-Z0-9]/', '', $trackingNumber);

if ($trackingNumber === '') {
    respond(['success' => false, 'message' => 'Please enter a tracking number.'], 422);
}

function callAPI($method, $url, $data = null, $token = null) {
    $curl = curl_init();
    $headers = ['Content-Type: application/json'];
    if ($token) $headers[] = "Authorization: Bearer $token";

    $options = [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT        => 15,
    ];
    if ($data) $options[CURLOPT_POSTFIELDS] = json_encode($data);

    curl_setopt_array($curl, $options);
    $response = curl_exec($curl);
    $error    = curl_error($curl);
    curl_close($curl);

    if ($error) return [null, $error];
    return [json_decode($response, true), null];
}

$url = "https://codsolution.co/ship/Api/track_parcel_ssl/?tracking_number=" . urlencode($trackingNumber);
[$parcelData, $err] = callAPI('GET', $url);

if ($err) {
    respond(['success' => false, 'message' => 'Tracking service is unavailable. Please try again.'], 502);
}
if (empty($parcelData)) {
    respond(['success' => false, 'message' => "No shipment found for $trackingNumber"], 404);
}

respond(['success' => true, 'tracking_number' => $trackingNumber, 'data' => $parcelData]);