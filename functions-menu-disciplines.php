<?php
/**
 * Ajouter automatiquement les disciplines au menu
 */

/**
 * Ajoute les disciplines au menu principal comme sous-menu
 */
function sygasb_add_disciplines_to_menu($items, $args) {
    // Seulement pour le menu principal
    if ($args->theme_location != 'primary') {
        return $items;
    }
    
    // Vérifier que le modèle existe
    if (!class_exists('SYGASB_Discipline_Model')) {
        return $items;
    }
    
    $discipline_model = new SYGASB_Discipline_Model();
    $disciplines = $discipline_model->get_all(array('status' => 'active'));
    
    if (!$disciplines) {
        return $items;
    }
    
    // Trouver l'item "Disciplines" dans le menu
    $menu_items = array();
    $parent_id = 0;
    
    foreach ($items as $item) {
        $menu_items[] = $item;
        
        // Si c'est l'item "Disciplines", on stocke son ID
        if (stripos($item->title, 'Discipline') !== false && $item->menu_item_parent == '0') {
            $parent_id = $item->ID;
        }
    }
    
    // Si on a trouvé le parent "Disciplines"
    if ($parent_id > 0) {
        $discipline_items = array();
        
        foreach ($disciplines as $discipline) {
            $item = new stdClass();
            $item->ID = 'discipline-' . $discipline->id;
            $item->db_id = 'discipline-' . $discipline->id;
            $item->title = $discipline->name;
            $item->url = home_url('/discipline?id=' . $discipline->id);
            $item->menu_order = 999;
            $item->menu_item_parent = $parent_id;
            $item->type = '';
            $item->object = 'custom';
            $item->object_id = 'discipline-' . $discipline->id;
            $item->classes = array('menu-item', 'menu-item-type-custom');
            $item->target = '';
            $item->attr_title = '';
            $item->description = '';
            $item->xfn = '';
            $item->status = '';
            
            $discipline_items[] = $item;
        }
        
        // Fusionner les items
        $items = array_merge($menu_items, $discipline_items);
    }
    
    return $items;
}
add_filter('wp_nav_menu_objects', 'sygasb_add_disciplines_to_menu', 10, 2);

/**
 * Ajouter une classe CSS au parent "Disciplines" pour le dropdown
 */
function sygasb_menu_parent_class($classes, $item, $args) {
    if ($args->theme_location == 'primary') {
        if (stripos($item->title, 'Discipline') !== false && $item->menu_item_parent == '0') {
            $classes[] = 'dropdown';
        }
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'sygasb_menu_parent_class', 10, 3);

/**
 * Ajouter les attributs data-bs-toggle pour Bootstrap dropdown
 */
function sygasb_menu_link_attributes($atts, $item, $args) {
    if ($args->theme_location == 'primary') {
        if (stripos($item->title, 'Discipline') !== false && $item->menu_item_parent == '0') {
            $atts['class'] = 'nav-link dropdown-toggle';
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['href'] = '#';
            $atts['role'] = 'button';
            $atts['aria-expanded'] = 'false';
        }
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'sygasb_menu_link_attributes', 20, 3);

/**
 * Entourer les sous-menus avec la classe dropdown-menu
 */
function sygasb_nav_menu_submenu_css_class($classes) {
    $classes[] = 'dropdown-menu';
    return $classes;
}
add_filter('nav_menu_submenu_css_class', 'sygasb_nav_menu_submenu_css_class');

/**
 * Ajouter classe dropdown-item aux items du dropdown
 */
function sygasb_submenu_item_class($classes, $item, $args) {
    if ($args->theme_location == 'primary' && $item->menu_item_parent != '0') {
        // Supprimer nav-item et nav-link des sous-menus
        $classes = array_diff($classes, array('nav-item'));
        
        // Modifier les attributs du lien
        add_filter('nav_menu_link_attributes', function($atts, $link_item) use ($item) {
            if ($link_item->ID == $item->ID) {
                $atts['class'] = 'dropdown-item';
            }
            return $atts;
        }, 30, 2);
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'sygasb_submenu_item_class', 20, 3);
