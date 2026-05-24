<?php
$BOT_TOKEN = "8966778002:AAGG1eQTy83T1_aS-4b78e4tfEIvrduVZss";
$OWNER_ID = "8586849798";

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data && isset($_POST['text'])) {
    $data = $_POST;
}

$sms_text = $data['text'] ?? '';
$sms_from = $data['from'] ?? '';

if (empty($sms_text)) {
    http_response_code(400);
    exit('No SMS data');
}

// Extract amount
$amount = 0;
preg_match('/(?:Rs\.?|INR)\s?(\d+(?:\.\d{2})?)/i', $sms_text, $amount_match);
if ($amount_match) $amount = floatval($amount_match[1]);

// Extract UTR
$utr = '';
preg_match('/(?:UTR|Transaction ID|Ref No)[:\s]*([A-Z0-9]{10,18})/i', $sms_text, $utr_match);
if ($utr_match) $utr = $utr_match[1];

$message = "💰 Payment Received!\n\n"
         . "💵 Amount: ₹" . $amount . "\n"
         . "🔑 UTR: " . $utr . "\n"
         . "📱 From: " . $sms_from . "\n"
         . "📝 SMS: " . $sms_text;

file_get_contents("https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage?chat_id={$OWNER_ID}&text=" . urlencode($message));

echo json_encode(['status' => 'success', 'utr' => $utr, 'amount' => $amount]);
?>