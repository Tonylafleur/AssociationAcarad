<?php
// pages/contact.php - CONTENU SEULEMENT, sans structure HTML

// Traitement du formulaire
$nom = $email = $sujet = $message = '';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation des champs
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($nom)) {
        $errors['nom'] = 'Le nom est obligatoire';
    }
    
    if (empty($email)) {
        $errors['email'] = 'L\'email est obligatoire';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'L\'email n\'est pas valide';
    }
    
    if (empty($sujet)) {
        $errors['sujet'] = 'Le sujet est obligatoire';
    }
    
    if (empty($message)) {
        $errors['message'] = 'Le message est obligatoire';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Le message doit contenir au moins 10 caractères';
    }
    
    // Si aucune erreur, traitement du formulaire
    if (empty($errors)) {
        // Ici vous pouvez ajouter l'envoi d'email ou l'enregistrement en base de données
        // Exemple: mail('contact@acarad.org', $sujet, $message, "From: $email");
        
        $success = true;
        
        // Réinitialisation des champs
        $nom = $email = $sujet = $message = '';
    }
}
?>

<style>
:root {
    --primary-blue: #4361ee;
    --secondary-blue: #3a56d4;
    --dark-blue: #2a48c4;
    --light-blue: #f0f4ff;
    --success-green: #28a745;
    --warning-orange: #fd7e14;
    --danger-red: #dc3545;
    --light-gray: #f8f9fa;
    --medium-gray: #e9ecef;
    --dark-gray: #6c757d;
    --text-dark: #212529;
    --border-radius: 16px;
    --box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

/* Hero Section avec image */
.contact-hero-section {
    background:url('/assets/images/phonecontact.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    padding: 140px 0 100px;
    position: relative;
    overflow: hidden;
    clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
}

.contact-hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.05) 0%, transparent 50%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.contact-hero-content {
    position: relative;
    z-index: 2;
}

.contact-hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    color: white;
    margin-bottom: 1.5rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    background: linear-gradient(135deg, #fff, #f0f4ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.contact-hero-subtitle {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    margin-bottom: 2rem;
    font-weight: 300;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

.contact-hero-image {
    position: relative;
    z-index: 2;
}

.hero-artwork {
    width: 100%;
    max-width: 400px;
    height: auto;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
    transition: var(--transition);
    border: 3px solid rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
}

.hero-artwork:hover {
    transform: perspective(1000px) rotateY(0deg) rotateX(0deg) scale(1.05);
    box-shadow: 0 25px 80px rgba(0,0,0,0.4);
}

/* Section Contact */
.contact-section {
    background: var(--light-gray);
}

.contact-container {
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    overflow: hidden;
    border: 1px solid var(--medium-gray);
}

.contact-form-container {
    padding: 3rem;
    background: white;
}

.contact-form-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 2rem;
    position: relative;
}

.contact-form-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 60px;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
    border-radius: 2px;
}

.contact-form .form-group {
    margin-bottom: 1.5rem;
}

.contact-form .form-label {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.contact-form .form-control {
    border: 2px solid var(--medium-gray);
    border-radius: 10px;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: var(--transition);
    background: var(--light-gray);
}

.contact-form .form-control:focus {
    border-color: var(--primary-blue);
    background: white;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
}

.contact-form textarea.form-control {
    resize: vertical;
    min-height: 120px;
    font-size: 0.95rem;
}

.contact-submit-btn {
    background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
    border: none;
    border-radius: 10px;
    padding: 1rem 2rem;
    font-weight: 600;
    font-size: 1rem;
    transition: var(--transition);
    width: 100%;
    margin-top: 1rem;
}

.contact-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
}

/* Informations de contact - TAILLE RÉDUITE */
.contact-info-container {
    padding: 2.5rem;
    background: linear-gradient(135deg, var(--light-blue), #e0e7ff);
    height: 100%;
    position: relative;
}

.contact-info-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(67,97,238,0.05)"/></svg>');
    background-size: 40px 40px;
}

.contact-info-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 1.5rem;
    position: relative;
    z-index: 1;
}

.contact-info-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    position: relative;
    z-index: 1;
    transition: var(--transition);
    padding: 0.75rem;
    border-radius: 8px;
}

.contact-info-item:hover {
    background: rgba(255,255,255,0.5);
    transform: translateX(3px);
}

/* ICÔNES RÉDUITES */
.contact-info-icon {
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-blue);
    font-size: 1rem;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
    flex-shrink: 0;
    transition: var(--transition);
}

.contact-info-item:hover .contact-info-icon {
    transform: scale(1.05);
}

/* TEXTE RÉDUIT */
.contact-info-content h4 {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.25rem;
    font-size: 0.9rem;
}

.contact-info-content p {
    color: var(--dark-gray);
    margin: 0;
    line-height: 1.4;
    font-size: 0.85rem;
}

.contact-social-links {
    margin-top: 2rem;
    position: relative;
    z-index: 1;
}

.contact-social-links h4 {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.social-icons {
    display: flex;
    gap: 0.5rem;
}

/* ICÔNES SOCIALES RÉDUITES */
.social-icon {
    width: 38px;
    height: 38px;
    background: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-blue);
    text-decoration: none;
    transition: var(--transition);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    font-size: 0.9rem;
}

.social-icon:hover {
    transform: translateY(-2px);
    background: var(--primary-blue);
    color: white;
    box-shadow: 0 6px 15px rgba(67, 97, 238, 0.3);
}

/* Section Carte */
.contact-map-section {
    background: white;
}

.contact-map-container {
    text-align: center;
}

.contact-map-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 2rem;
    position: relative;
}

.contact-map-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
    border-radius: 2px;
}

.map-wrapper {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
    border: 1px solid var(--medium-gray);
}

/* Section FAQ */
.contact-faq-section {
    background: var(--light-gray);
}

.contact-faq-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 2rem;
    position: relative;
}

.contact-faq-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
    border-radius: 2px;
}

.accordion {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
}

.accordion-item {
    border: none;
    border-bottom: 1px solid var(--medium-gray);
    background: white;
}

.accordion-item:last-child {
    border-bottom: none;
}

.accordion-button {
    background: white;
    border: none;
    padding: 1.25rem 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
    font-size: 0.95rem;
    transition: var(--transition);
}

.accordion-button:not(.collapsed) {
    background: var(--light-blue);
    color: var(--primary-blue);
    box-shadow: none;
}

.accordion-button:focus {
    box-shadow: none;
    border-color: transparent;
}

.accordion-body {
    padding: 1.25rem 1.5rem;
    background: white;
    color: var(--dark-gray);
    line-height: 1.6;
    font-size: 0.9rem;
}

/* Alertes */
.alert {
    border: none;
    border-radius: 10px;
    padding: 1rem 1.25rem;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
    border-left: 4px solid var(--success-green);
}

/* Validation */
.invalid-feedback {
    font-weight: 500;
    margin-top: 0.25rem;
    padding: 0.4rem 0.75rem;
    background: rgba(220, 53, 69, 0.1);
    border-radius: 6px;
    border-left: 3px solid var(--danger-red);
    font-size: 0.8rem;
}

/* Responsive */
@media (max-width: 992px) {
    .contact-hero-section {
        background-attachment: scroll;
        padding: 120px 0 80px;
    }
    
    .contact-hero-title {
        font-size: 2.8rem;
    }
    
    .hero-artwork {
        max-width: 300px;
        margin: 2rem auto 0;
    }
}

@media (max-width: 768px) {
    .contact-hero-section {
        padding: 100px 0 60px;
        clip-path: polygon(0 0, 100% 0, 100% 95%, 0 100%);
    }
    
    .contact-hero-title {
        font-size: 2.2rem;
    }
    
    .contact-hero-subtitle {
        font-size: 1rem;
    }
    
    .contact-form-container,
    .contact-info-container {
        padding: 2rem 1.5rem;
    }
    
    .contact-map-title,
    .contact-faq-title {
        font-size: 1.7rem;
    }
    
    .hero-artwork {
        max-width: 250px;
        transform: none;
    }
    
    .hero-artwork:hover {
        transform: scale(1.05);
    }
    
    /* Encore plus compact sur mobile */
    .contact-info-item {
        gap: 0.6rem;
        margin-bottom: 1.25rem;
        padding: 0.6rem;
    }
    
    .contact-info-icon {
        width: 36px;
        height: 36px;
        font-size: 0.9rem;
    }
    
    .contact-info-content h4 {
        font-size: 0.85rem;
    }
    
    .contact-info-content p {
        font-size: 0.8rem;
    }
    
    .social-icon {
        width: 36px;
        height: 36px;
        font-size: 0.85rem;
    }
}

@media (max-width: 576px) {
    .contact-hero-title {
        font-size: 1.8rem;
    }
    
    .contact-form-container,
    .contact-info-container {
        padding: 1.5rem 1.25rem;
    }
    
    .contact-info-title {
        font-size: 1.1rem;
        margin-bottom: 1.25rem;
    }
    
    .contact-info-item {
        margin-bottom: 1rem;
    }
    
    .hero-artwork {
        max-width: 200px;
    }
}

/* Animations */
@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.slide-in-left {
    animation: slideInLeft 0.6s ease-out;
}

.slide-in-right {
    animation: slideInRight 0.6s ease-out;
}

.fade-in {
    animation: fadeInUp 0.6s ease-out;
}

.image-float {
    animation: float 3s ease-in-out infinite;
}
</style>

<!-- Contenu HTML avec image dans la hero section -->
<section class="contact-hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="contact-hero-content fade-in">
                    <h1 class="contact-hero-title">Contactez-nous</h1>
                    <p class="contact-hero-subtitle">Nous sommes à votre écoute pour toute question, suggestion ou collaboration concernant l'art et la culture africaine</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#contact-form" class="btn btn-light btn-lg">
                            <i class="fas fa-envelope me-2"></i>Écrivez-nous
                        </a>
                        <a href="tel:+237672651959" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-phone me-2"></i>Nous appeler
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact-hero-image slide-in-right">
                    <img src="https://images.unsplash.com/photo-1562564052-f87c51b5d321?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1964&q=80" 
                         alt="Art africain contemporain - ACARAD" 
                         class="hero-artwork image-float">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact-section py-5" id="contact-form">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="contact-form-container slide-in-left">
                                <h2 class="contact-form-title">Envoyez-nous un message</h2>
                                
                                <?php if ($success): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="" class="contact-form">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="nom" class="form-label">Nom complet *</label>
                                                <input type="text" class="form-control <?php echo isset($errors['nom']) ? 'is-invalid' : ''; ?>" 
                                                       id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" required>
                                                <?php if (isset($errors['nom'])): ?>
                                                    <div class="invalid-feedback"><?php echo $errors['nom']; ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email" class="form-label">Adresse email *</label>
                                                <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                                       id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                                                <?php if (isset($errors['email'])): ?>
                                                    <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="sujet" class="form-label">Sujet *</label>
                                        <input type="text" class="form-control <?php echo isset($errors['sujet']) ? 'is-invalid' : ''; ?>" 
                                               id="sujet" name="sujet" value="<?php echo htmlspecialchars($sujet); ?>" required>
                                        <?php if (isset($errors['sujet'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['sujet']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="message" class="form-label">Message *</label>
                                        <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" 
                                                  id="message" name="message" rows="5" required><?php echo htmlspecialchars($message); ?></textarea>
                                        <?php if (isset($errors['message'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['message']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary contact-submit-btn">
                                        <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="contact-info-container slide-in-right">
                                <h3 class="contact-info-title">Nos coordonnées</h3>
                                
                                <div class="contact-info-item">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h4>Adresse</h4>
                                        <p>Rue des pavées<br>école publique, Bonassama-Bonaberi</p>
                                    </div>
                                </div>
                                
                                <div class="contact-info-item">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h4>Téléphone</h4>
                                        <p>+237 672 651 959</p>
                                        <p>+7 903 290 1959</p>
                                    </div>
                                </div>
                                
                                <div class="contact-info-item">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h4>Email</h4>
                                        <p>contact@acarad.org</p>
                                    </div>
                                </div>
                                
                                <div class="contact-info-item">
                                    <div class="contact-info-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="contact-info-content">
                                        <h4>Horaires</h4>
                                        <p>Lun - Ven: 9h - 18h<br>Sam: 10h - 16h</p>
                                    </div>
                                </div>
                                
                                <div class="contact-social-links">
                                    <h4>Suivez-nous</h4>
                                    <div class="social-icons">
                                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Carte -->
<section class="contact-map-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="contact-map-container fade-in">
                    <h2 class="contact-map-title">Notre localisation</h2>
                    <div class="map-wrapper">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.391835487572!2d9.67221527482056!3d4.138220996005661!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1061141a1d5d8d5f%3A0x7c0f4c1d21b8b0b0!2sBonassama%2C%20Douala%2C%20Cameroon!5e0!3m2!1sen!2sfr!4v1698765432105!5m2!1sen!2sfr" 
                                width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="contact-faq-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="contact-faq-title text-center">Questions fréquentes</h2>
                <div class="accordion" id="contactFAQ">
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <i class="fas fa-question-circle me-3"></i>Comment puis-je soutenir ACARAD ?
                            </button>
                        </h3>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                Vous pouvez nous soutenir de plusieurs manières : en faisant un don, en devenant bénévole, en participant à nos événements ou en devenant partenaire. Visitez notre page "Nous soutenir" pour plus d'informations détaillées sur chaque option.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <i class="fas fa-question-circle me-3"></i>Proposez-vous des visites guidées ?
                            </button>
                        </h3>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                Oui, nous proposons des visites guidées de nos expositions et ateliers. Les visites peuvent être réservées à l'avance par téléphone ou via notre formulaire de contact. Des visites de groupe sont également possibles avec réservation préalable.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <i class="fas fa-question-circle me-3"></i>Puis-je exposer mes œuvres à ACARAD ?
                            </button>
                        </h3>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                Nous sommes toujours ouverts à découvrir de nouveaux talents. Veuillez nous envoyer votre portfolio et une description de votre travail via notre formulaire de contact. Notre équipe artistique examinera votre demande et vous répondra sous 2 semaines maximum.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Script amélioré pour la validation en temps réel
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (form) {
        // Validation en temps réel
        const inputs = form.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                validateField(this);
                this.classList.remove('is-invalid');
            });
            
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
        
        // Validation à la soumission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            inputs.forEach(input => {
                if (!validateField(input)) {
                    isValid = false;
                }
            });
            
            if (isValid) {
                // Simulation d'envoi
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Envoi en cours...';
                
                setTimeout(() => {
                    form.submit();
                }, 2000);
            }
        });
    }
    
    function validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        
        switch(field.id) {
            case 'nom':
                if (value.length < 2) {
                    showError(field, 'Le nom doit contenir au moins 2 caractères');
                    isValid = false;
                }
                break;
                
            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    showError(field, 'Veuillez entrer une adresse email valide');
                    isValid = false;
                }
                break;
                
            case 'sujet':
                if (value.length < 3) {
                    showError(field, 'Le sujet doit contenir au moins 3 caractères');
                    isValid = false;
                }
                break;
                
            case 'message':
                if (value.length < 10) {
                    showError(field, 'Le message doit contenir au moins 10 caractères');
                    isValid = false;
                }
                break;
        }
        
        if (isValid) {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
        }
        
        return isValid;
    }
    
    function showError(field, message) {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');
        
        // Supprimer l'ancien message d'erreur
        let existingError = field.parentNode.querySelector('.invalid-feedback');
        if (existingError) {
            existingError.remove();
        }
        
        // Ajouter le nouveau message d'erreur
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }
    
    // Animation d'apparition progressive des éléments
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observer les éléments à animer
    document.querySelectorAll('.contact-info-item, .social-icon, .accordion-item').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});
</script>