<?php
header('Content-Type: application/json');

$clientId = "AW1S9_1qMaJVzIVdMprSl8HU6zRpDjzEPRUiYLK1mNv9t2AS3Qt9ZabomsifX4BtJzJIdhmIBK6AsHfg";
$secret = "EB8eDy9heHHgrgULSuK2NjfMONrU4-g3Xw6FlOOR7KSlyESGJtMO5L7O3BgCiLzcUvJs_yH825e1fiSD";

$data = json_decode(file_get_contents("php://input"), true);
$amount = $data['amount'];

// 1️⃣ Obtenir token PayPal
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.sandbox.paypal.com/v1/oauth2/token");
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, "$clientId:$secret");
curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Accept: application/json", "Accept-Language: en_US"]);
$tokenResponse = curl_exec($ch);
curl_close($ch);

$accessToken = json_decode($tokenResponse, true)['access_token'];

// 2️⃣ Créer ordre PayPal
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.sandbox.paypal.com/v2/checkout/orders");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $accessToken"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "intent" => "CAPTURE",
    // 2conversion en usd
"purchase_units" => [[ 
    "amount" => [
        "currency_code"=>"USD",
        "value"=>$amount
    ]
]]
]));
$orderResponse = curl_exec($ch);
curl_close($ch);

echo $orderResponse;

?>