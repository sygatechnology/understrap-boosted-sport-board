<?php
/**
 * Surcharge du Customizer pour ajouter l'option Orange Boosted
 */

if (!defined('ABSPATH')) {
    exit;
}

if ( ! function_exists( 'understrap_customize_register' ) ) {
	/**
	 * Register basic support (site title, header text color) for the Theme Customizer.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer reference.
	 */
	function understrap_customize_register( $wp_customize ) {
		$settings = array( 'blogname', 'header_textcolor' );
		foreach ( $settings as $setting ) {
			$get_setting = $wp_customize->get_setting( $setting );
			if ( $get_setting instanceof WP_Customize_Setting ) {
				$get_setting->transport = 'postMessage';
			}
		}

		// Override default partial for custom logo.
		$wp_customize->selective_refresh->add_partial(
			'custom_logo',
			array(
				'settings'            => array( 'custom_logo' ),
				'selector'            => '.custom-logo-link',
				'render_callback'     => 'understrap_customize_partial_custom_logo',
				'container_inclusive' => false,
			)
		);
	}
}
add_action( 'customize_register', 'understrap_customize_register' );

if ( ! function_exists( 'understrap_customize_partial_custom_logo' ) ) {
	/**
	 * Callback for rendering the custom logo, used in the custom_logo partial.
	 *
	 * @return string The custom logo markup or the site title.
	 */
	function understrap_customize_partial_custom_logo() {
		if ( has_custom_logo() ) {
			return get_custom_logo();
		} else {
			return get_bloginfo( 'name' );
		}
	}
}

/**
 * Supprimer la fonction du parent et la remplacer
 */
remove_action('customize_register', 'understrap_theme_customize_register');

if (!function_exists('understrap_child_theme_customize_register')) {
    /**
     * Register individual settings through customizer's API.
     *
     * @param WP_Customize_Manager $wp_customize Customizer reference.
     */
    function understrap_child_theme_customize_register($wp_customize) {

        // Theme layout settings.
        $wp_customize->add_section(
            'understrap_theme_layout_options',
            array(
                'title'       => __('Theme Layout Settings', 'understrap-boosted-sport-board'),
                'capability'  => 'edit_theme_options',
                'description' => __('Container width and sidebar defaults', 'understrap-boosted-sport-board'),
                'priority'    => apply_filters('understrap_theme_layout_options_priority', 160),
            )
        );

        // ========================================
        // NOUVEAU: Option Orange Boosted
        // ========================================
        $wp_customize->add_setting(
            'understrap_use_boosted',
            array(
                'default'           => 'yes',
                'type'              => 'theme_mod',
                'sanitize_callback' => 'sanitize_text_field',
                'capability'        => 'edit_theme_options',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Control(
                $wp_customize,
                'understrap_use_boosted',
                array(
                    'label'       => __('Utiliser Orange Boosted', 'understrap-boosted-sport-board'),
                    'description' => __('Orange Boosted est recommandé pour ce thème (design Orange). Si désactivé, utilisera Bootstrap standard.', 'understrap-boosted-sport-board'),
                    'section'     => 'understrap_theme_layout_options',
                    'type'        => 'select',
                    'choices'     => array(
                        'yes' => __('Oui - Orange Boosted (Recommandé)', 'understrap-boosted-sport-board'),
                        'no'  => __('Non - Bootstrap standard', 'understrap-boosted-sport-board'),
                    ),
                    'priority'    => 5,
                )
            )
        );

        // Bootstrap Version
        $wp_customize->add_setting(
            'understrap_bootstrap_version',
            array(
                'default'           => 'bootstrap5',
                'type'              => 'theme_mod',
                'sanitize_callback' => 'sanitize_text_field',
                'capability'        => 'edit_theme_options',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Control(
                $wp_customize,
                'understrap_bootstrap_version',
                array(
                    'label'       => __( 'Bootstrap Version', 'understrap' ),
					'description' => __( 'Choose between Bootstrap 4 and Bootstrap 5', 'understrap' ),
					'section'     => 'understrap_theme_layout_options',
					'type'        => 'select',
                    'choices'     => array(
                        'boosted5' => __('Boosted 5', 'understrap-boosted-sport-board'),
                        'bootstrap4' => __('Bootstrap 4', 'understrap-boosted-sport-board'),
                        'bootstrap5' => __('Bootstrap 5', 'understrap-boosted-sport-board'),
                    ),
                    'priority'    => 10,
                )
            )
        );

        $wp_customize->add_setting(
            'understrap_container_type',
            array(
                'default'           => 'container',
                'type'              => 'theme_mod',
                'sanitize_callback' => 'sanitize_text_field',
                'capability'        => 'edit_theme_options',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Control(
                $wp_customize,
                'understrap_container_type',
                array(
                    'label'       => __('Container Width', 'understrap-boosted-sport-board'),
                    'description' => __('Choose between Bootstrap\'s container and container-fluid', 'understrap-boosted-sport-board'),
                    'section'     => 'understrap_theme_layout_options',
                    'type'        => 'select',
                    'choices'     => array(
                        'container'       => __('Fixed width container', 'understrap-boosted-sport-board'),
                        'container-fluid' => __('Full width container', 'understrap-boosted-sport-board'),
                    ),
                    'priority'    => 15,
                )
            )
        );

        $wp_customize->add_setting(
            'understrap_navbar_type',
            array(
                'default'           => 'collapse',
                'type'              => 'theme_mod',
                'sanitize_callback' => 'sanitize_text_field',
                'capability'        => 'edit_theme_options',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Control(
                $wp_customize,
                'understrap_navbar_type',
                array(
                    'label'       => __('Responsive Navigation Type', 'understrap-boosted-sport-board'),
                    'description' => __('Choose between an expanding and collapsing navbar or an offcanvas drawer.', 'understrap-boosted-sport-board'),
                    'section'     => 'understrap_theme_layout_options',
                    'type'        => 'select',
                    'choices'     => array(
                        'collapse'  => __('Collapse', 'understrap-boosted-sport-board'),
                        'offcanvas' => __('Offcanvas', 'understrap-boosted-sport-board'),
                    ),
                    'priority'    => 20,
                )
            )
        );

        $wp_customize->add_setting(
            'understrap_sidebar_position',
            array(
                'default'           => 'right',
                'type'              => 'theme_mod',
                'sanitize_callback' => 'sanitize_text_field',
                'capability'        => 'edit_theme_options',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Control(
                $wp_customize,
                'understrap_sidebar_position',
                array(
                    'label'       => __('Sidebar Positioning', 'understrap-boosted-sport-board'),
                    'description' => __('Set sidebar\'s default position. Can either be: right, left, both or none.', 'understrap-boosted-sport-board'),
                    'section'     => 'understrap_theme_layout_options',
                    'type'        => 'select',
                    'choices'     => array(
                        'right' => __('Right sidebar', 'understrap-boosted-sport-board'),
                        'left'  => __('Left sidebar', 'understrap-boosted-sport-board'),
                        'both'  => __('Left & Right sidebars', 'understrap-boosted-sport-board'),
                        'none'  => __('No sidebar', 'understrap-boosted-sport-board'),
                    ),
                    'priority'    => 25,
                )
            )
        );

        $wp_customize->add_setting(
            'understrap_site_info_override',
            array(
                'default'           => '',
                'type'              => 'theme_mod',
                'sanitize_callback' => 'wp_kses_post',
                'capability'        => 'edit_theme_options',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Control(
                $wp_customize,
                'understrap_site_info_override',
                array(
                    'label'       => __('Footer Site Info', 'understrap-boosted-sport-board'),
                    'description' => __('Override Understrap\'s site info located at the footer of the page.', 'understrap-boosted-sport-board'),
                    'section'     => 'understrap_theme_layout_options',
                    'type'        => 'textarea',
                    'priority'    => 30,
                )
            )
        );

        $understrap_site_info = $wp_customize->get_setting('understrap_site_info_override');
        if ($understrap_site_info instanceof WP_Customize_Setting) {
            $understrap_site_info->transport = 'postMessage';
        }
    }
}
add_action('customize_register', 'understrap_child_theme_customize_register');

if ( ! function_exists( 'understrap_customize_sanitize_select' ) ) {
	/**
	 * Sanitize select.
	 *
	 * @since 1.2.0 Renamed from understrap_theme_slug_sanitize_select()
	 *
	 * @param string               $input   Slug to sanitize.
	 * @param WP_Customize_Setting $setting Setting instance.
	 * @return string|bool Sanitized slug if it is a valid choice; the setting default for
	 *                     invalid choices and false in all other cases.
	 */
	function understrap_customize_sanitize_select( $input, $setting ) {

		// Ensure input is a slug (lowercase alphanumeric characters, dashes and underscores are allowed only).
		$input = sanitize_key( $input );

		$control = $setting->manager->get_control( $setting->id );
		if ( ! $control instanceof WP_Customize_Control ) {
			return false;
		}

		// Get the list of possible select options.
		$choices = $control->choices;

		// If the input is a valid key, return it; otherwise, return the default.
		return ( array_key_exists( $input, $choices ) ? $input : $setting->default );

	}
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
if ( ! function_exists( 'understrap_customize_preview_js' ) ) {
	/**
	 * Setup JS integration for live previewing.
	 */
	function understrap_customize_preview_js() {
		$file    = '/js/customizer.js';
		$version = filemtime( get_template_directory() . $file );
		if ( false === $version ) {
			$version = time();
		}

		wp_enqueue_script(
			'understrap_customizer',
			get_template_directory_uri() . $file,
			array( 'customize-preview' ),
			(string) $version,
			true
		);
	}
}
add_action( 'customize_preview_init', 'understrap_customize_preview_js' );

/**
 * Loads javascript for conditionally showing customizer controls.
 */
if ( ! function_exists( 'understrap_customize_controls_js' ) ) {
	/**
	 * Setup JS integration for live previewing.
	 *
	 * @since 1.1.0
	 */
	function understrap_customize_controls_js() {
		$file    = '/js/customizer-controls.js';
		$version = filemtime( get_template_directory() . $file );
		if ( false === $version ) {
			$version = time();
		}

		wp_enqueue_script(
			'understrap_customizer',
			get_template_directory_uri() . $file,
			array( 'customize-preview' ),
			(string) $version,
			true
		);
	}
}
add_action( 'customize_controls_enqueue_scripts', 'understrap_customize_controls_js' );

if ( ! function_exists( 'understrap_default_navbar_type' ) ) {
	/**
	 * Overrides the responsive navbar type for Bootstrap 4.
	 *
	 * @since 1.1.0
	 *
	 * @param string $current_mod Current navbar type.
	 * @return string Maybe filtered navbar type.
	 */
	function understrap_default_navbar_type( $current_mod ) {

		if ( 'bootstrap5' !== get_theme_mod( 'understrap_bootstrap_version' ) ) {
			$current_mod = 'collapse';
		}

		return $current_mod;
	}
}
add_filter( 'theme_mod_understrap_navbar_type', 'understrap_default_navbar_type', 20 );
