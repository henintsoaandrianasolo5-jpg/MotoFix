<?php
// LAYOUT FOOTER //
$currentUrl = $_GET["url"] ?? "";
if (in_array($currentUrl, ["connexion", "inscription"], true)) {
    echo '<script src="/assets/js/toast.js?v=3"></script>' . "\n";
    require_once ROOT . '/views/layouts/chat-floating.php';
    echo "</body>\n</html>";
    return;
}
?>
<footer class="site-footer footer-maquette">
    <div class="container footer-wrap">

        <div class="footer-col footer-contact footer-area-contact">
            <div class="footer-contact-item">
                <span class="footer-icon"><i class="bi bi-envelope"></i></span>
                <span>support@motofix.fr</span>
            </div>

            <div class="footer-contact-item">
                <span class="footer-icon"><i class="bi bi-phone"></i></span>
                <span>01 23 45 67 89</span>
            </div>

            <div class="footer-socials">
                <a href="https://web.facebook.com" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://www.youtube.com" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            </div>
        </div>

        <div class="footer-col footer-area-about">
            <h4>À propos</h4>
            <ul>
                <li><a href="<?= url('a-propos') ?>">Présentation</a></li>
                <li><a href="/?url=services">Réparation Services</a></li>
                <li><a href="/?url=produits">Pièces</a></li>
                <li><a href="/?url=produit&id=9">Batterie</a></li>
            </ul>
        </div>

        <div class="footer-col footer-area-shop">
            <h4>Boutique</h4>
            <ul>
                <li><a href="/?url=produits">Freinage</a></li>
                <li><a href="/?url=produits">Pneus</a></li>
                <li><a href="/?url=produits">Batterie</a></li>
                <li><a href="/?url=produits">Accessoires</a></li>
            </ul>
        </div>

        <div class="footer-col footer-area-support">
            <h4>Support</h4>
            <ul>
                <li><a href="/?url=reservation">Réservation</a></li>
                <li><a href="<?= url('livraison') ?>">Livraison</a></li>
                <li><a href="<?= url('a-propos') ?>">Mentions légales</a></li>
                <li><a href="<?= url('a-propos') ?>">Politique de confidentialité</a></li>
            </ul>
        </div>

        <div class="footer-col footer-newsletter footer-area-newsletter">
            <h4>Newsletter</h4>
            <p>Recevez nos offres et nouveautés moto.</p>

            <form action="/?url=newsletter" method="post" class="newsletter-form">
                <input type="email" placeholder="Email" name="newsletter_email">
                <button type="submit" name="newsletter_submit" value="1">S’inscrire</button>
            </form>
        </div>
    </div>

    <div class="container footer-bottom-bar">
        <p class="footer-copy">© 2026 MotoFix. Tous droits réservés.</p>
    </div>
</footer>

<?php require_once ROOT . '/views/layouts/chat-floating.php'; ?>
<script src="/assets/js/toast.js?v=3"></script>
</body>
</html>
