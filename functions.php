<?php
/**
 * Understrap Child Theme functions
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue scripts and styles
 */
function understrap_child_enqueue_styles() {
    $parent_style = 'understrap-styles';
    $use_boosted = get_theme_mod('understrap_bootstrap_version', 'boosted5') === 'boosted5';
    
    // Désenregistrer Bootstrap par défaut d'Understrap
    if($use_boosted) {

        sygasb_remove_parent_assets();

        wp_enqueue_style(
            'boosted-css',
            get_stylesheet_directory_uri() . '/css/theme-boosted5.min.css',
            [],
            '5.3.8'
        );

        wp_enqueue_style(
            'understrap-child-styles',
            get_stylesheet_directory_uri() . '/style.css',
            ['boosted-css'],
            wp_get_theme()->get('Version')
        );

        /*wp_enqueue_style(
            'sygasb-custom',
            get_stylesheet_directory_uri() . '/css/custom.css',
            ['boosted-css'],
            '1.0.0'
        );*/

        wp_enqueue_script(
            'boosted-js',
            get_stylesheet_directory_uri() . '/js/theme-boosted5.min.js',
            ['jquery'],
            '5.3.8',
            true
        );
    }
    
    // Style parent
    /*wp_enqueue_style(
        $parent_style,
        get_template_directory_uri() . '/css/theme.min.css',
        array($framework_dependency),
        wp_get_theme()->get('Version')
    );*/
    
    
    
    // Scripts personnalisés
    /*wp_enqueue_script(
        'understrap-child-scripts',
        get_stylesheet_directory_uri() . '/js/child-theme.js',
        array('jquery', $framework_js_dependency),
        wp_get_theme()->get('Version'),
        true
    );*/
}
add_action('wp_enqueue_scripts', 'understrap_child_enqueue_styles', 100);

function sygasb_remove_parent_assets() {
    wp_dequeue_style('understrap-styles');
    wp_deregister_style('understrap-styles');

    wp_dequeue_script('understrap-scripts');
    wp_deregister_script('understrap-scripts');
}

/**
 * Menus personnalisés
 */
function understrap_child_menus() {
    register_nav_menus(array(
        'footer-menu-1' => __('Footer Menu 1', 'understrap-boosted-sport-board'),
        'footer-menu-2' => __('Footer Menu 2', 'understrap-boosted-sport-board'),
        'footer-menu-3' => __('Footer Menu 3', 'understrap-boosted-sport-board'),
    ));
}
add_action('after_setup_theme', 'understrap_child_menus');

/**
 * Zones de widgets
 */
function understrap_child_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer 1', 'understrap-boosted-sport-board'),
        'id'            => 'footer-1',
        'description'   => __('Colonne 1 du footer', 'understrap-boosted-sport-board'),
        'before_widget' => '<div class="footer-widget mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 2', 'understrap-boosted-sport-board'),
        'id'            => 'footer-2',
        'description'   => __('Colonne 2 du footer', 'understrap-boosted-sport-board'),
        'before_widget' => '<div class="footer-widget mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 3', 'understrap-boosted-sport-board'),
        'id'            => 'footer-3',
        'description'   => __('Colonne 3 du footer', 'understrap-boosted-sport-board'),
        'before_widget' => '<div class="footer-widget mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 4', 'understrap-boosted-sport-board'),
        'id'            => 'footer-4',
        'description'   => __('Colonne 4 du footer', 'understrap-boosted-sport-board'),
        'before_widget' => '<div class="footer-widget mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Sidebar Événements', 'understrap-boosted-sport-board'),
        'id'            => 'sidebar-events',
        'description'   => __('Sidebar pour la page événements', 'understrap-boosted-sport-board'),
        'before_widget' => '<div class="widget mb-4">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'understrap_child_widgets_init');

/**
 * Support des images à la une
 */
add_theme_support('post-thumbnails');
set_post_thumbnail_size(800, 600, true);

/**
 * Tailles d'images personnalisées
 */
add_image_size('discipline-thumb', 400, 300, true);
add_image_size('event-thumb', 600, 400, true);
add_image_size('hero-image', 1920, 800, true);

/**
 * Personnalisation du logo
 */
function understrap_child_custom_logo_setup() {
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'understrap_child_custom_logo_setup');

/**
 * Ajouter des classes CSS aux éléments de menu
 */
function understrap_child_nav_menu_css_class($classes, $item, $args) {
    if ($args->theme_location == 'primary') {
        $classes[] = 'nav-item';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'understrap_child_nav_menu_css_class', 10, 3);

function understrap_child_nav_menu_link_attributes($atts, $item, $args) {
    if ($args->theme_location == 'primary') {
        $atts['class'] = 'nav-link';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'understrap_child_nav_menu_link_attributes', 10, 3);

/**
 * Personnalisation de l'excerpt
 */
function understrap_child_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'understrap_child_excerpt_length');

function understrap_child_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'understrap_child_excerpt_more');

/**
 * Ajouter un shortcode pour afficher le logo
 */
function understrap_child_logo_shortcode() {
    if (has_custom_logo()) {
        return get_custom_logo();
    }
    return '<a href="' . esc_url(home_url('/')) . '">' . get_bloginfo('name') . '</a>';
}
add_shortcode('site_logo', 'understrap_child_logo_shortcode');

/**
 * Breadcrumb personnalisé
 */
function understrap_child_breadcrumb() {
    if (!is_front_page()) {
        echo '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
        echo '<li class="breadcrumb-item"><a href="' . home_url() . '">Accueil</a></li>';
        
        if (is_category() || is_single()) {
            $category = get_the_category();
            if ($category) {
                echo '<li class="breadcrumb-item"><a href="' . get_category_link($category[0]->term_id) . '">' . $category[0]->cat_name . '</a></li>';
            }
            if (is_single()) {
                echo '<li class="breadcrumb-item active">' . get_the_title() . '</li>';
            }
        } elseif (is_page()) {
            echo '<li class="breadcrumb-item active">' . get_the_title() . '</li>';
        }
        
        echo '</ol></nav>';
    }
}

/**
 * Fonction helper pour afficher les statistiques
 */
function get_association_stats() {
    global $wpdb;
    
    $stats = array();
    
    // Nombre de membres actifs
    $members_table = $wpdb->prefix . 'sygasb_users';
    $stats['members'] = $wpdb->get_var("SELECT COUNT(*) FROM $members_table WHERE status = 'active'");
    
    // Nombre de disciplines
    $disciplines_table = $wpdb->prefix . 'sygasb_disciplines';
    $stats['disciplines'] = $wpdb->get_var("SELECT COUNT(*) FROM $disciplines_table WHERE status = 'active'");
    
    // Nombre d'événements cette année
    $events_table = $wpdb->prefix . 'sygasb_events';
    $stats['events'] = $wpdb->get_var("SELECT COUNT(*) FROM $events_table WHERE YEAR(start_date) = YEAR(NOW())");
    
    return $stats;
}

/**
 * Personnalisation du Customizer
 */
function understrap_child_customize_register($wp_customize) {
    // Section Contact
    $wp_customize->add_section('contact_info', array(
        'title'    => __('Informations de Contact', 'understrap-boosted-sport-board'),
        'priority' => 30,
    ));
    
    // Adresse
    $wp_customize->add_setting('contact_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('contact_address', array(
        'label'    => __('Adresse', 'understrap-boosted-sport-board'),
        'section'  => 'contact_info',
        'type'     => 'textarea',
    ));
    
    // Email
    $wp_customize->add_setting('contact_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label'    => __('Email', 'understrap-boosted-sport-board'),
        'section'  => 'contact_info',
        'type'     => 'email',
    ));
    
    // Téléphone
    $wp_customize->add_setting('contact_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_phone', array(
        'label'    => __('Téléphone', 'understrap-boosted-sport-board'),
        'section'  => 'contact_info',
        'type'     => 'text',
    ));
    
    // Réseaux sociaux
    $wp_customize->add_section('social_links', array(
        'title'    => __('Réseaux Sociaux', 'understrap-boosted-sport-board'),
        'priority' => 31,
    ));
    
    $social_networks = array('facebook', 'twitter', 'instagram', 'linkedin', 'youtube');
    
    foreach ($social_networks as $network) {
        $wp_customize->add_setting('social_' . $network, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control('social_' . $network, array(
            'label'    => ucfirst($network) . ' URL',
            'section'  => 'social_links',
            'type'     => 'url',
        ));
    }
}
add_action('customize_register', 'understrap_child_customize_register');

/**
 * Ajouter Bootstrap Icons
 */
function understrap_child_bootstrap_icons() {
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css',
        array(),
        '1.11.0'
    );
}
add_action('wp_enqueue_scripts', 'understrap_child_bootstrap_icons');

/**
 * Inclure le système de menu dropdown pour les disciplines
 */
require_once get_stylesheet_directory() . '/functions-disciplines-menu.php';

/**
 * Inclure la surcharge du Customizer
 */
require_once get_stylesheet_directory() . '/inc/customizer.php';
