// Fonction pour envoyer les données à Telegram
function sendToTelegram(type, details = {}) {
    const page = window.location.pathname.split('/').pop() || 'index.php';
    
    const data = {
        type: type,
        page: page,
        details: details
    };
    
    fetch('send_telegram.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    }).catch(error => {
        console.error('Error sending to Telegram:', error);
    });
}

// Log des visites de page
document.addEventListener('DOMContentLoaded', function() {
    const pageName = window.location.pathname.split('/').pop() || 'index.php';
    sendToTelegram('Visite de page', { page: pageName });
});

