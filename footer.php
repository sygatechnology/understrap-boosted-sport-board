<?php
/**
 * The template for displaying the footer
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

</div><!-- #content -->

<footer class="site-footer" id="colophon">
    <div class="container">
        <div class="row">
            <!-- Footer Column 1 -->
            <div class="col-md-3 mb-4 mb-md-0">
                <?php if (is_active_sidebar('footer-1')): ?>
                    <?php dynamic_sidebar('footer-1'); ?>
                <?php else: ?>
                    <h3>À propos</h3>
                    <p>Association Sportive d'entreprise</p>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo home_url('/qui-sommes-nous'); ?>">Qui sommes-nous</a></li>
                        <li><a href="<?php echo home_url('/reglement'); ?>">Règlement intérieur</a></li>
                        <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                    </ul>
                <?php endif; ?>
            </div>
            
            <!-- Footer Column 2 -->
            <div class="col-md-3 mb-4 mb-md-0">
                <?php if (is_active_sidebar('footer-2')): ?>
                    <?php dynamic_sidebar('footer-2'); ?>
                <?php else: ?>
                    <h3>Disciplines</h3>
                    <?php
                    // Afficher les disciplines dynamiquement
                    if (class_exists('SYGASB_Discipline_Model')) {
                        $discipline_model = new SYGASB_Discipline_Model();
                        $disciplines = $discipline_model->get_all(array('status' => 'active', 'limit' => 5));
                        if ($disciplines) {
                            echo '<ul class="list-unstyled">';
                            foreach ($disciplines as $discipline) {
                                echo '<li><a href="' . home_url('/disciplines?discipline_id=' . $discipline->id) . '">' . esc_html($discipline->name) . '</a></li>';
                            }
                            echo '</ul>';
                        }
                    }
                    ?>
                <?php endif; ?>
            </div>
            
            <!-- Footer Column 3 -->
            <div class="col-md-3 mb-4 mb-md-0">
                <?php if (is_active_sidebar('footer-3')): ?>
                    <?php dynamic_sidebar('footer-3'); ?>
                <?php else: ?>
                    <h3>Liens rapides</h3>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo home_url('/nous-rejoindre'); ?>">Nous rejoindre</a></li>
                        <li><a href="<?php echo home_url('/evenements'); ?>">Calendrier</a></li>
                        <li><a href="<?php echo home_url('/actualites'); ?>">Actualités</a></li>
                        <li><a href="<?php echo home_url('/espace-membre'); ?>">Espace membre</a></li>
                    </ul>
                <?php endif; ?>
            </div>
            
            <!-- Footer Column 4 - Contact -->
            <div class="col-md-3 mb-4 mb-md-0">
                <?php if (is_active_sidebar('footer-4')): ?>
                    <?php dynamic_sidebar('footer-4'); ?>
                <?php else: ?>
                    <h3>Contact</h3>
                    <?php if (get_theme_mod('contact_address')): ?>
                        <p>
                            <i class="bi bi-geo-alt"></i>
                            <?php echo nl2br(esc_html(get_theme_mod('contact_address'))); ?>
                        </p>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('contact_email')): ?>
                        <p>
                            <i class="bi bi-envelope"></i>
                            <a href="mailto:<?php echo esc_attr(get_theme_mod('contact_email')); ?>">
                                <?php echo esc_html(get_theme_mod('contact_email')); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('contact_phone')): ?>
                        <p>
                            <i class="bi bi-telephone"></i>
                            <?php echo esc_html(get_theme_mod('contact_phone')); ?>
                        </p>
                    <?php endif; ?>
                    
                    <!-- Réseaux sociaux -->
                    <div class="social-links mt-3">
                        <?php
                        $social_networks = array(
                            'facebook' => 'bi-facebook',
                            'twitter' => 'bi-twitter',
                            'instagram' => 'bi-instagram',
                            'linkedin' => 'bi-linkedin',
                            'youtube' => 'bi-youtube'
                        );
                        
                        foreach ($social_networks as $network => $icon) {
                            $url = get_theme_mod('social_' . $network);
                            if ($url) {
                                echo '<a href="' . esc_url($url) . '" target="_blank" class="me-2" aria-label="' . ucfirst($network) . '">';
                                echo '<i class="bi ' . $icon . '" style="font-size: 1.5rem;"></i>';
                                echo '</a>';
                            }
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">
                        &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Tous droits réservés.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">
                        <a href="<?php echo home_url('/mentions-legales'); ?>">Mentions légales</a> |
                        <a href="<?php echo home_url('/politique-de-confidentialite'); ?>">Politique de confidentialité</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
