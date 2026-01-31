<!-- Fichier: /associationacarad/includes/banner.php -->
<div class="top-banner">
    <div class="banner-content">
        <?php if (file_exists(__DIR__ . '/../assets/images/logoA.png')) : ?>
            <img src="/assets/images/logoA.png" alt="Logo <?php echo htmlspecialchars(SITE_NAME); ?>" class="banner-logo">
        <?php else : ?>
            <span class="logo-alt"><?php echo htmlspecialchars(SITE_NAME); ?></span>
        <?php endif; ?>
    </div>
</div>