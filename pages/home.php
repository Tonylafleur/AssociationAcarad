<div class="home-page">
    <!-- Arrière-plan avec overlay amélioré -->
    <div class="background-wrapper">
        <div class="blurred-background" style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('/assets/images/sculpture3.jpg') no-repeat center center;
            background-size: cover;
            filter: blur(8px) brightness(0.6);
            z-index: -2;
        "></div>
        <div class="overlay" style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(44, 44, 44, 0.9) 0%, rgba(30, 30, 30, 0.8) 100%);
            z-index: -1;
        "></div>
    </div>

    <!-- Section Hero améliorée -->
    <section class="hero-section">
        <div class="hero-background" style="
            background: linear-gradient(135deg, rgba(44, 44, 44, 0.85) 0%, rgba(30, 30, 30, 0.75) 100%), 
                        url('/assets/images/herob.jpg') no-repeat center center/cover;
        "></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">Bienvenue chez</div>
                <h1 class="hero-title">ACARAD</h1>
                <p class="hero-subtitle">
                    <span class="acronym">A</span>ssociation pour la Valorisation des Savoirs, des 
                    <span class="acronym">C</span>ultures <span class="acronym">A</span>fricaines et la 
                    <span class="acronym">R</span>econnexion des <span class="acronym">A</span>fros 
                    <span class="acronym">D</span>escendants.
                </p>
                <div class="hero-actions">
                    <a href="?page=qui-sommes-nous" class="btn btn-primary">
                        <i class="bi bi-info-circle me-2"></i>Qui sommes-nous?
                    </a>
                    <a href="?page=contact" class="btn btn-outline-light">
                        <i class="bi bi-envelope me-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Diversités Culturelles -->
    <section class="diversity-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Exploration Culturelle</span>
                <h2 class="section-title">Nos Diversités</h2>
                <p class="section-subtitle">Découvrez la richesse et la beauté des cultures africaines à travers nos différents domaines d'expression</p>
            </div>

            <div class="diversity-grid">
                <!-- Carte Art -->
                <div class="diversity-card">
                    <div class="card-image" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('/assets/images/art3.jpg')">
                        <div class="card-overlay">
                            <div class="card-icon">
                                <i class="bi bi-palette2"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Art</h3>
                        <p class="card-description">Exploration de la créativité à travers la peinture, la sculpture et plus encore.</p>
                        <div class="card-cta">
                            <span class="cta-text">Explorer l'art</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Carte Musique -->
                <div class="diversity-card">
                    <div class="card-image" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('/assets/images/musique3.jpg')">
                        <div class="card-overlay">
                            <div class="card-icon">
                                <i class="bi bi-music-note-beamed"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Musique</h3>
                        <p class="card-description">Célébration des sons et rythmes qui unissent les cultures.</p>
                        <div class="card-cta">
                            <span class="cta-text">Découvrir la musique</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Carte Mode -->
                <div class="diversity-card">
                    <div class="card-image" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('/assets/images/mode9.jpg')">
                        <div class="card-overlay">
                            <div class="card-icon">
                                <i class="bi bi-bag"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Mode</h3>
                        <p class="card-description">Mise en valeur des tendances et traditions vestimentaires.</p>
                        <div class="card-cta">
                            <span class="cta-text">Voir la mode</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </div>

                <!-- Carte Diversités Culturelles -->
                <div class="diversity-card">
                    <div class="card-image" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('/assets/images/danse7.jpg')">
                        <div class="card-overlay">
                            <div class="card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Diversités Culturelles</h3>
                        <p class="card-description">Préservation et partage des danses culturelles uniques.</p>
                        <div class="card-cta">
                            <span class="cta-text">Explorer les cultures</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Vidéo Présentation -->
    <section class="video-section">
        <div class="container">
            <div class="video-wrapper">
                <div class="video-content">
                    <div class="section-header">
                        <span class="section-label">Présentation</span>
                        <h2 class="section-title">Découvrez ACARAD en Vidéo</h2>
                        <p class="section-subtitle">Plongez au cœur de notre mission et découvrez l'impact de notre association à travers cette vidéo de présentation</p>
                    </div>
                    
                    <div class="video-container">
                        <div class="video-placeholder">
                            <div class="play-button">
                                <i class="bi bi-play-fill"></i>
                            </div>
                            <img src="/assets/images/video-thumbnail.jpg" alt="Vidéo de présentation ACARAD" class="video-thumbnail">
                        </div>
                        <div class="video-info">
                            <h4>Notre Mission en Action</h4>
                            <p>Découvrez comment nous œuvrons pour la valorisation des cultures africaines et la reconnexion des afros descendants.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Localisation -->
    <section class="location-section">
        <div class="container">
            <div class="location-wrapper">
                <div class="location-content">
                    <div class="section-header">
                        <span class="section-label">Localisation</span>
                        <h2 class="section-title">Où nous trouver ?</h2>
                        <p class="section-subtitle">Venez nous rencontrer et découvrir nos activités sur place</p>
                    </div>
                    
                    <div class="location-info">
                        <div class="info-card">
                            <div class="info-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="info-content">
                                <h4>Notre Siège</h4>
                                <p>Douala, Cameroun</p>
                                <small>Association ACARAD</small>
                            </div>
                        </div>
                        
                        <div class="info-card">
                            <div class="info-icon">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div class="info-content">
                                <h4>Horaires d'ouverture</h4>
                                <p>Lundi - Vendredi: 9h - 18h</p>
                                <small>Samedi: 10h - 16h</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="map-container">
                    <div class="map-wrapper">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.952912260219!2d3.375295414266757!3d6.527631624287793!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8b2ae68280c1%3A0xdc9e87a367c3d9cb!2sLagos%2C%20Nigeria!5e0!3m2!1sen!2s!4v1625069312920!5m2!1sen!2s" 
                            allowfullscreen="" 
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
@font-face {
    font-family: 'TOMMYHILFIGERAF';
    src: url('/assets/fonts/TOMMYHILFIGERAF.ttf') format('truetype'),
         url('/assets/fonts/TOMMYHILFIGERAF.woff') format('woff'),
         url('/assets/fonts/TOMMYHILFIGERAF.woff2') format('woff2');
    font-weight: normal;
    font-style: normal;
    font-display: swap;
}

.hero-title {
    font-family: 'TommyHilfiger', 'Playfair Display', serif;
}

:root {
    --gold-primary: #D4AF37;
    --gold-dark: #B8860B;
    --gold-light: #F5E8C8;
    --gray-dark: #2C2C2C;
    --gray-medium: #4A4A4A;
    --gray-light: #F5F5F5;
    --white: #ffffff;
    --black: #000000;
    --text-dark: #2C2C2C;
    --text-light: #666666;
    --border-radius: 12px;
    --shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.15);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Reset et base */
.home-page {
    position: relative;
    min-height: 100vh;
}

/* Section Hero */
.hero-section {
    position: relative;
    height: 80vh;
    min-height: 600px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover !important;
}

.hero-content {
    text-align: center;
    color: var(--white);
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
}

.hero-badge {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 1.5rem;
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: var(--white);
}

.hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(3rem, 8vw, 6rem);
    font-weight: 700;
    margin-bottom: 1.5rem;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
    background: linear-gradient(135deg, var(--white) 0%, var(--gold-primary) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.3rem;
    line-height: 1.6;
    margin-bottom: 2.5rem;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
    opacity: 0.95;
    color: var(--white);
}

.acronym {
    font-weight: 700;
    color: var(--gold-primary);
}

.hero-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary {
    background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%);
    color: var(--white);
    border: none;
    padding: 12px 24px;
    border-radius: var(--border-radius);
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--gold-dark) 0%, #A67C00 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
    color: var(--white);
}

.btn-outline-light {
    background: transparent;
    color: var(--white);
    border: 2px solid var(--white);
    padding: 12px 24px;
    border-radius: var(--border-radius);
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
}

.btn-outline-light:hover {
    background: var(--white);
    color: var(--gray-dark);
    transform: translateY(-2px);
}

/* Section Diversités */
.diversity-section {
    padding: 100px 0;
    position: relative;
    background: var(--white);
}

.section-header {
    text-align: center;
    margin-bottom: 4rem;
}

.section-label {
    display: inline-block;
    background: linear-gradient(135deg, var(--gray-dark), var(--gray-medium));
    color: var(--white);
    padding: 6px 20px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.section-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.1rem;
    color: var(--text-light);
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.diversity-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.diversity-card {
    background: var(--white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    cursor: pointer;
    border: 1px solid var(--gray-light);
}

.diversity-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-lg);
    border-color: var(--gold-primary);
}

.card-image {
    height: 200px;
    position: relative;
    background-size: cover !important;
    background-position: center !important;
}

.card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(44, 44, 44, 0.8), rgba(74, 74, 74, 0.6));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
}

.diversity-card:hover .card-overlay {
    opacity: 1;
}

.card-icon {
    color: var(--gold-primary);
    font-size: 2.5rem;
}

.card-content {
    padding: 1.5rem;
}

.card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.card-description {
    color: var(--text-light);
    line-height: 1.5;
    margin-bottom: 1rem;
}

.card-cta {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-medium);
    font-weight: 600;
    transition: var(--transition);
}

.diversity-card:hover .card-cta {
    color: var(--gold-primary);
    transform: translateX(5px);
}

.card-cta i {
    color: var(--gold-primary);
    transition: var(--transition);
}

/* Section Vidéo */
.video-section {
    padding: 100px 0;
    background: var(--gray-light);
}

.video-wrapper {
    max-width: 900px;
    margin: 0 auto;
}

.video-container {
    background: var(--white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
}

.video-placeholder {
    position: relative;
    height: 400px;
    background: linear-gradient(135deg, var(--gray-dark), var(--gray-medium));
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.video-thumbnail {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.play-button {
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    z-index: 2;
    transition: var(--transition);
}

.play-button i {
    font-size: 2rem;
    color: var(--gray-dark);
    margin-left: 4px;
}

.play-button:hover {
    transform: scale(1.1);
    background: var(--gold-primary);
}

.play-button:hover i {
    color: var(--white);
}

.video-info {
    padding: 2rem;
    text-align: center;
}

.video-info h4 {
    font-family: 'Playfair Display', serif;
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.video-info p {
    color: var(--text-light);
    line-height: 1.6;
}

/* Section Localisation */
.location-section {
    padding: 100px 0;
    background: var(--white);
}

.location-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.location-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.info-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: var(--gray-light);
    border-radius: var(--border-radius);
    transition: var(--transition);
    border: 1px solid transparent;
}

.info-card:hover {
    transform: translateX(10px);
    background: var(--gray-dark);
    color: var(--white);
    border-color: var(--gold-primary);
}

.info-card:hover * {
    color: var(--white) !important;
}

.info-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--gray-dark), var(--gray-medium));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: 1.5rem;
    flex-shrink: 0;
    transition: var(--transition);
}

.info-card:hover .info-icon {
    background: var(--gold-primary);
}

.info-content h4 {
    font-family: 'Playfair Display', serif;
    margin-bottom: 0.5rem;
    color: var(--text-dark);
    transition: var(--transition);
}

.info-content p {
    color: var(--text-light);
    margin: 0;
    font-weight: 500;
    transition: var(--transition);
}

.info-content small {
    color: var(--text-light);
    opacity: 0.8;
    transition: var(--transition);
}

.map-container {
    height: 400px;
}

.map-wrapper {
    width: 100%;
    height: 100%;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
}

.map-wrapper iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section {
        height: 70vh;
        min-height: 500px;
    }
    
    .hero-title {
        font-size: clamp(2.5rem, 10vw, 4rem);
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .hero-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .diversity-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .location-wrapper {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .video-placeholder {
        height: 250px;
    }
    
    .info-card {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .diversity-section,
    .video-section,
    .location-section {
        padding: 60px 0;
    }
    
    .card-content {
        padding: 1rem;
    }
    
    .video-info {
        padding: 1.5rem;
    }
}
</style>

<script>
// Animation pour les cartes de diversité
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.diversity-card');
    
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 200);
    });
    
    // Gestion du clic sur la vidéo
    const videoPlaceholder = document.querySelector('.video-placeholder');
    if (videoPlaceholder) {
        videoPlaceholder.addEventListener('click', function() {
            // Ici vous pouvez ajouter la logique pour lancer la vidéo
            alert('Fonctionnalité vidéo à implémenter');
        });
    }
});
</script>