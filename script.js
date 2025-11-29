// Animation d'entrée et slider pour les images Memoji
document.addEventListener('DOMContentLoaded', function() {
    const memojiImages = document.querySelectorAll('.memoji-image');
    const title = document.querySelector('.title');
    const loginButton = document.querySelector('.login-button');
    const description = document.querySelector('.description');
    let currentImageIndex = 0;
    let animationInterval;

    // Fonction pour changer d'image
    function showImage(index) {
        memojiImages.forEach((img, i) => {
            if (i === index) {
                img.classList.add('active');
            } else {
                img.classList.remove('active');
            }
        });
    }

    // Animation automatique des images
    function startAnimation() {
        animationInterval = setInterval(() => {
            currentImageIndex = (currentImageIndex + 1) % memojiImages.length;
            showImage(currentImageIndex);
        }, 3000); // Change toutes les 3 secondes
    }

    // Animation initiale - afficher la première image
    if (memojiImages.length > 0) {
        showImage(0);
        
        // Démarrer l'animation après le chargement initial
        setTimeout(() => {
            startAnimation();
        }, 2000);
    }
    
    // Animation du titre et du contenu
    [title, loginButton, description].forEach((element, index) => {
        if (element) {
            element.style.opacity = '0';
            element.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                element.style.transition = 'all 0.6s ease-out';
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }, 500 + (index * 150));
        }
    });

    // Pause au survol
    const heroSection = document.querySelector('.hero-section');
    if (heroSection) {
        heroSection.addEventListener('mouseenter', () => {
            clearInterval(animationInterval);
        });
        heroSection.addEventListener('mouseleave', () => {
            startAnimation();
        });
    }
});

