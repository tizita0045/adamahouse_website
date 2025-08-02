<?php
// Include Chapa API key
$chapa_api_key = 'YOUR_CHAPA_SECRET';

$amount = $_GET['amount'];
$property_id = $_GET['property_id'];

$data = [
  'amount' => $amount,
  'currency' => 'ETB',
  'callback_url' => "http://localhost/adamahouse/chapa/verify.php?property_id=$property_id",
  'return_url' => "http://localhost/adamahouse/dashboard/landlord.php",
  'tx_ref' => uniqid('del_')
];

$ch = curl_init('https://api.chapa.co/v1/transaction/initialize');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  'Authorization: Bearer ' . $chapa_api_key,
  'Content-Type: application/json',
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$response = json_decode($response, true);

if ($response['status'] === 'success') {
  header('Location: ' . $response['data']['checkout_url']);
}
?>