<?php
session_start();

// Vérifier si une action est demandée
if(isset($_GET['action'])) {
    $action = $_GET['action'];
    $session_id = session_id();
    
    // Créer un fichier JSON pour stocker la décision admin pour cette session
    $decision_file = 'admin_decisions_' . $session_id . '.json';
    
    $decision = array(
        'action' => $action,
        'timestamp' => time(),
        'status' => 'pending',
        'session_id' => $session_id
    );
    
    file_put_contents($decision_file, json_encode($decision));
    
    switch($action) {
        case 'otp':
            echo "✅ Action OTP confirmée - Le client sera redirigé vers la page VBV";
            break;
            
        case 'valid_otp':
            echo "✅ Code OTP validé - Le client sera redirigé vers la page de succès";
            break;
            
        case 'invalid_otp':
            echo "❌ Code OTP invalide - Le client sera ramené au formulaire OTP";
            break;
            
        case 'redirect':
            echo "✅ Redirection confirmée - Le client sera redirigé vers iCloud.com";
            break;
            
        default:
            echo "Action non reconnue";
            break;
    }
} else {
    echo "Aucune action spécifiée";
}
?>

