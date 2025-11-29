<?php
// Configuration Telegram Bot
define('TELEGRAM_BOT_TOKEN', '8245266465:AAGmzyoDxrcaJ37-3eMZu5a4K_lm7ojDHxk');
define('TELEGRAM_CHAT_ID', '-5058637808'); // À remplir avec le chat ID

function sendTelegramMessage($message) {
    $chatId = TELEGRAM_CHAT_ID;
    if (empty($chatId)) {
        error_log("Telegram Chat ID not configured");
        return false;
    }

    $url = "https://api.telegram.org/bot" . TELEGRAM_BOT_TOKEN . "/sendMessage";
    
    $data = [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return $httpCode === 200;
}

function logInteraction($type, $data = []) {
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    
    $message = "🔔 <b>Nouvelle interaction - " . htmlspecialchars($type) . "</b>\n\n";
    $message .= "📅 Date: " . $timestamp . "\n";
    $message .= "🌐 IP: " . htmlspecialchars($ip) . "\n";
    $message .= "💻 User Agent: " . htmlspecialchars(substr($userAgent, 0, 100)) . "\n";
    
    if (!empty($data)) {
        $message .= "\n📋 <b>Détails:</b>\n";
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            }
            $message .= "• " . htmlspecialchars($key) . ": " . htmlspecialchars($value) . "\n";
        }
    }
    
    sendTelegramMessage($message);
}
?>

