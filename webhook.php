<?php
$botToken = "YOUR_BOT_TOKEN";
$apiKey = "YOUR_API_KEY";
$verifyUrl = "https://api.doniapay.com/v2/order/synchronize/confirm";

$input = file_get_contents('php://input');
$data = json_decode($input, true);
$transactionId = $data['transaction_id'] ?? $data['ids'] ?? '';

if (empty($transactionId)) exit;

$ch = curl_init($verifyUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["transaction_id" => $transactionId]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Signature-Key: $apiKey",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);
$res = json_decode($response, true);

if ($res && (isset($res['status']) && in_array($res['status'], ['Paid', 'COMPLETED', 1, 'success']))) {
    $meta = json_decode($res['dn_mt'] ?? '{}', true);
    $chatId = $meta['chat_id'] ?? null;
    if ($chatId) {
        $text = "✅ Payment Successful!\nTransaction ID: " . $transactionId;
        file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=".urlencode($text));
    }
}
?>