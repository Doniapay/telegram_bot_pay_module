<?php
$botToken = "YOUR_BOT_TOKEN";
$apiKey = "YOUR_API_KEY";
$apiUrl = "https://api.doniapay.com/v2/order/synchronize/prepare";

$update = json_decode(file_get_contents('php://input'), true);
if (!$update) exit;

$chatId = $update["message"]["chat"]["id"] ?? null;
$message = $update["message"]["text"] ?? null;
$name = $update["message"]["from"]["first_name"] ?? "Customer";

if ($message == "/start") {
    $text = "Welcome to DoniaPay Bot! Type /pay to initiate a payment.";
    file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=".urlencode($text));
}

if ($message == "/pay") {
    $rawData = [
        "dn_su"  => "https://yourdomain.com/success",
        "dn_cu"  => "https://yourdomain.com/cancel",
        "dn_wu"  => "https://yourdomain.com/webhook.php",
        "dn_am"  => "100",
        "dn_cn"  => $name,
        "dn_ce"  => "customer@telegram.com",
        "dn_mt"  => json_encode(["chat_id" => $chatId]),
        "dn_rt"  => "GET"
    ];

    $payload = base64_encode(json_encode($rawData));
    $signature = hash_hmac('sha256', $payload, $apiKey);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['dp_payload' => $payload]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "X-Signature-Key: $apiKey",
        "donia-signature: $signature",
        "Content-Type: application/json"
    ]);

    $response = curl_exec($ch);
    curl_close($ch);
    $result = json_decode($response, true);

    if (isset($result['status']) && ($result['status'] == 1 || $result['status'] == 'success')) {
        $paymentUrl = $result['payment_url'];
        $keyboard = json_encode([
            'inline_keyboard' => [[['text' => 'Pay Now 💳', 'url' => $paymentUrl]]]
        ]);
        $text = "Please complete your payment by clicking the button below:";
        file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=".urlencode($text)."&reply_markup=".urlencode($keyboard));
    } else {
        $text = "Failed to generate payment link. Please try again.";
        file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=".urlencode($text));
    }
}
?>