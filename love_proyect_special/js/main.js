// Amor Eterno - Main JavaScript File
// Created with love for a special person

class LoveApp {
    constructor() {
        this.currentSection = 'home';
        this.isMusicPlaying = false;
        this.typingTexts = [
            "Hola Mi Amor 💖",
            "Te Amo Más Que A Nada 💕",
            "Eres Mi Todo ❤️",
            "Mi Amor Eterno 💫"
        ];
        this.currentTypingIndex = 0;
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializeAnimations();
        this.createFloatingHearts();
        this.startTypingAnimation();
        this.setupNavigation();
        this.initializeLoadingScreen();
    }

    initializeLoadingScreen() {
        setTimeout(() => {
            document.getElementById('loading-screen').style.display = 'none';
            this.showWelcomeMessage();
        }, 3500);
    }

    showWelcomeMessage() {
        // Create welcome notification
        const notification = document.createElement('div');
        notification.className = 'welcome-notification animate-bounce-in';
        notification.innerHTML = `
            <div class="notification-content">
                <span class="heart-icon">💖</span>
                <span>Bienvenido a tu experiencia de amor</span>
                <button onclick="this.parentElement.parentElement.remove()">×</button>
            </div>
        `;

        // Add styles for notification
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(255, 20, 147, 0.95);
            color: white;
            padding: 15px 20px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            z-index: 10000;
            backdrop-filter: blur(10px);
            font-weight: 600;
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    setupEventListeners() {
        // Navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const target = e.target.getAttribute('href').substring(1);
                this.navigateToSection(target);
            });
        });

        // Mobile menu toggle
        const navToggle = document.querySelector('.nav-toggle');
        if (navToggle) {
            navToggle.addEventListener('click', () => {
                document.querySelector('.nav-menu').classList.toggle('active');
            });
        }

        // Window resize
        window.addEventListener('resize', () => {
            this.handleResize();
        });

        // Scroll effects
        window.addEventListener('scroll', () => {
            this.handleScroll();
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            this.handleKeyboard(e);
        });
    }

    setupNavigation() {
        // Smooth scrolling navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    navigateToSection(sectionId) {
        // Hide current section
        document.querySelector('.section.active').classList.remove('active');

        // Show new section
        document.getElementById(sectionId).classList.add('active');

        // Update navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });
        document.querySelector(`[href="#${sectionId}"]`).classList.add('active');

        this.currentSection = sectionId;

        // Special animations for each section
        this.animateSectionEntrance(sectionId);
    }

    animateSectionEntrance(sectionId) {
        const section = document.getElementById(sectionId);
        const elements = section.querySelectorAll('.animate-on-enter');

        elements.forEach((element, index) => {
            element.style.animationDelay = `${index * 0.1}s`;
            element.classList.add('animate-fade-in-up');
        });
    }

    initializeAnimations() {
        // Add animation classes to elements
        document.querySelectorAll('.section-title').forEach(title => {
            title.classList.add('animate-on-enter');
        });

        document.querySelectorAll('.btn').forEach(btn => {
            btn.classList.add('animate-on-enter');
        });

        // Initialize AOS-like animations
        this.setupIntersectionObserver();
    }

    setupIntersectionObserver() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach(element => {
            observer.observe(element);
        });
    }

    createFloatingHearts() {
        const container = document.querySelector('.floating-hearts');
        if (!container) return;

        for (let i = 0; i < 20; i++) {
            const heart = document.createElement('div');
            heart.className = 'floating-heart';
            heart.textContent = '💖';
            heart.style.left = Math.random() * 100 + '%';
            heart.style.top = Math.random() * 100 + '%';
            heart.style.animationDelay = Math.random() * 6 + 's';
            heart.style.animationDuration = (Math.random() * 4 + 4) + 's';
            container.appendChild(heart);
        }
    }

    startTypingAnimation() {
        const typingElement = document.querySelector('.typing-text');
        const cursorElement = document.querySelector('.cursor');
        let currentTextIndex = 0;
        let currentCharIndex = 0;
        let isDeleting = false;

        const typeWriter = () => {
            const currentText = this.typingTexts[currentTextIndex];

            if (!isDeleting) {
                typingElement.textContent = currentText.substring(0, currentCharIndex + 1);
                currentCharIndex++;

                if (currentCharIndex === currentText.length) {
                    isDeleting = true;
                    setTimeout(typeWriter, 2000); // Pause at end
                    return;
                }
            } else {
                typingElement.textContent = currentText.substring(0, currentCharIndex);
                currentCharIndex--;

                if (currentCharIndex < 0) {
                    isDeleting = false;
                    currentTextIndex = (currentTextIndex + 1) % this.typingTexts.length;
                    setTimeout(typeWriter, 500); // Pause before next word
                    return;
                }
            }

            const typingSpeed = isDeleting ? 50 : 100;
            setTimeout(typeWriter, typingSpeed);
        };

        setTimeout(typeWriter, 1000);
    }

    handleScroll() {
        const scrolled = window.pageYOffset;
        const nav = document.querySelector('nav');

        // Change navbar style on scroll
        if (scrolled > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }

        // Parallax effect for hero section
        const hero = document.querySelector('.hero');
        if (hero) {
            hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    }

    handleResize() {
        // Adjust floating hearts position on resize
        const hearts = document.querySelectorAll('.floating-heart');
        hearts.forEach(heart => {
            if (Math.random() > 0.7) {
                heart.style.left = Math.random() * 100 + '%';
            }
        });
    }

    handleKeyboard(e) {
        // Keyboard shortcuts
        switch(e.key) {
            case 'ArrowRight':
                this.navigateNext();
                break;
            case 'ArrowLeft':
                this.navigatePrevious();
                break;
            case ' ':
                e.preventDefault();
                this.toggleMusic();
                break;
            case 'Escape':
                this.showExitConfirmation();
                break;
        }
    }

    navigateNext() {
        const sections = ['home', 'gallery', 'messages', 'memories', 'surprise'];
        const currentIndex = sections.indexOf(this.currentSection);
        const nextIndex = (currentIndex + 1) % sections.length;
        this.navigateToSection(sections[nextIndex]);
    }

    navigatePrevious() {
        const sections = ['home', 'gallery', 'messages', 'memories', 'surprise'];
        const currentIndex = sections.indexOf(this.currentSection);
        const prevIndex = currentIndex === 0 ? sections.length - 1 : currentIndex - 1;
        this.navigateToSection(sections[prevIndex]);
    }

    toggleMusic() {
        const audio = document.getElementById('bg-music');
        if (audio) {
            if (this.isMusicPlaying) {
                audio.pause();
                this.showNotification('🎵 Música pausada');
            } else {
                audio.play().catch(e => {
                    console.log('Audio autoplay blocked:', e);
                    this.showNotification('🎵 Haz clic en el botón de música para reproducir');
                });
                this.showNotification('🎵 Música reproduciéndose');
            }
            this.isMusicPlaying = !this.isMusicPlaying;
        }
    }

    showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'notification animate-slide-in-right';
        notification.textContent = message;

        notification.style.cssText = `
            position: fixed;
            top: 80px;
            right: 20px;
            background: rgba(255, 20, 147, 0.95);
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            font-weight: 600;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    showExitConfirmation() {
        if (confirm('¿Estás seguro de que quieres salir? Tu experiencia de amor se detendrá. 💔')) {
            window.close();
        }
    }

    // Utility methods
    static createHeartRain() {
        for (let i = 0; i < 50; i++) {
            setTimeout(() => {
                const heart = document.createElement('div');
                heart.textContent = '❤️';
                heart.style.cssText = `
                    position: fixed;
                    left: ${Math.random() * 100}%;
                    top: -50px;
                    font-size: ${Math.random() * 30 + 20}px;
                    color: ${['#ff1493', '#ff69b4', '#ffb6c1', '#ff6347'][Math.floor(Math.random() * 4)]};
                    pointer-events: none;
                    z-index: 9999;
                    animation: fall ${Math.random() * 3 + 2}s linear forwards;
                `;

                heart.style.animation = `fall ${Math.random() * 3 + 2}s linear forwards`;

                // Add fall animation
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes fall {
                        to {
                            transform: translateY(${window.innerHeight + 100}px) rotate(${Math.random() * 360}deg);
                            opacity: 0;
                        }
                    }
                `;
                document.head.appendChild(style);

                document.body.appendChild(heart);

                setTimeout(() => {
                    heart.remove();
                    style.remove();
                }, 5000);
            }, i * 100);
        }
    }

    static createSparkles(element) {
        for (let i = 0; i < 20; i++) {
            const sparkle = document.createElement('div');
            sparkle.textContent = '✨';
            sparkle.style.cssText = `
                position: absolute;
                left: ${Math.random() * 100}%;
                top: ${Math.random() * 100}%;
                font-size: ${Math.random() * 20 + 10}px;
                animation: sparkle 1s ease-out forwards;
                pointer-events: none;
            `;

            element.style.position = 'relative';
            element.appendChild(sparkle);

            setTimeout(() => sparkle.remove(), 1000);
        }
    }
}

// Global functions for HTML onclick handlers
function startExperience() {
    const app = new LoveApp();
    app.navigateToSection('gallery');
    LoveApp.createHeartRain();
    app.showNotification('¡Comienza tu viaje de amor! 💖');
}

function playMusic() {
    const app = new LoveApp();
    app.toggleMusic();
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new LoveApp();
});

// Export for use in other modules
window.LoveApp = LoveApp;