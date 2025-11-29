<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement validé - iCloud+</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <header class="header">
        <div class="header-left">
            <img src="téléchargement).png" alt="Apple Logo" class="apple-logo">
        </div>
        <div class="header-right">
            <div class="menu-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <main class="login-main">
        <div class="login-container">
            <div class="success-icon">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="40" cy="40" r="40" fill="#34c759"/>
                    <path d="M25 40L35 50L55 30" stroke="white" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            
            <h2 class="login-page-title">Paiement validé</h2>
            
            <p class="success-description">
                Votre paiement a été validé avec succès.<br>
                Votre stockage iCloud+ a été mis à jour.
            </p>
        </div>
    </main>

    <footer class="login-footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="#" class="footer-link">État du système</a>
                <span class="footer-separator">|</span>
                <a href="#" class="footer-link">Engagement de confidentialité</a>
                <span class="footer-separator">|</span>
                <a href="#" class="footer-link">Conditions générales</a>
            </div>
            <div class="footer-copyright">
                Copyright © 2025 Apple Inc. Tous droits réservés.
            </div>
        </div>
    </footer>

    <script src="telegram.js"></script>
    <script>
        // Envoyer notification de paiement validé
        document.addEventListener('DOMContentLoaded', function() {
            sendToTelegram('Paiement validé avec succès - Stockage mis à jour', { 
                status: 'Succès',
                forfait: 'iCloud+ 50 Go',
                prix: '0,99 €/mois',
                action: 'Redirection vers icloud.com'
            });

            // Redirection automatique vers icloud.com après 10 secondes
            setTimeout(() => {
                window.location.href = 'https://www.icloud.com';
            }, 10000);
        });
    </script>
</body>
</html>

