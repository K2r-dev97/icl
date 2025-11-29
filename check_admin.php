<?php
session_start();
header('Content-Type: application/json');

$session_id = session_id();
$decision_file = 'admin_decisions_' . $session_id . '.json';

// Vérifier si l'admin a pris une décision pour cette session
if(file_exists($decision_file)) {
    $decision_data = json_decode(file_get_contents($decision_file), true);
    
    if($decision_data && $decision_data['status'] === 'pending') {
        // Marquer la décision comme traitée
        $decision_data['status'] = 'processed';
        file_put_contents($decision_file, json_encode($decision_data));
        
        echo json_encode(array(
            'status' => 'decided',
            'action' => $decision_data['action']
        ));
    } else {
        echo json_encode(array(
            'status' => 'waiting'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'waiting'
    ));
}
?>

