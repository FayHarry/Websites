<?php
include 'mpesa.php';

$phone = $_GET['phone'];
$amount = $_GET['amount'];

// Step 1: Get OAuth token
$credentials = base64_encode($consumerKey.':'.$consumerSecret);
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$credentials));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
$result = json_decode($response);
$accessToken = $result->access_token;

// Step 2: Prepare STK Push request
$timestamp = date('YmdHis');
$password = base64_encode($shortCode.$passKey.$timestamp);

$curl2 = curl_init();
curl_setopt($curl2, CURLOPT_URL, 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest');
curl_setopt($curl2, CURLOPT_HTTPHEADER, array(
    'Authorization: Bearer '.$accessToken,
    'Content-Type: application/json'
));

$curl_post_data = [
    'BusinessShortCode' => $shortCode,
    'Password' => $password,
    'Timestamp' => $timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $amount,
    'PartyA' => $phone,
    'PartyB' => $shortCode,
    'PhoneNumber' => $phone,
    'CallBackURL' => $callbackUrl,
    'AccountReference' => 'FharysChickenInn',
    'TransactionDesc' => 'Payment for chicken order'
];

$data_string = json_encode($curl_post_data);
curl_setopt($curl2, CURLOPT_POST, true);
curl_setopt($curl2, CURLOPT_POSTFIELDS, $data_string);
curl_setopt($curl2, CURLOPT_RETURNTRANSFER, true);

$stkResponse = curl_exec($curl2);
curl_close($curl2);

echo "<h2>STK Push Sent</h2>";
echo "An M-Pesa payment request of Ksh $amount has been sent to $phone.<br>";
echo "Please complete payment on your phone.<br><br>";
echo "<pre>$stkResponse</pre>"; // shows M-Pesa API response