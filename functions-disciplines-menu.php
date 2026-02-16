<?php
/**
 * Système de menu dropdown automatique pour les disciplines
 * Ajoute automatiquement toutes les disciplines actives au menu
 */

/**
 * Ajouter les disciplines au menu principal comme dropdown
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
    
    // Convertir les items en array
    $items_array = is_array($items) ? $items : iterator_to_array($items);
    $parent_id = null;
    
    // Trouver l'item "Disciplines" dans le menu
    foreach ($items_array as $item) {
        if (stripos($item->title, 'Discipline') !== false && $item->menu_item_parent == '0') {
            $parent_id = $item->ID;
            break;
        }
    }
    
    // Si on a trouvé le parent "Disciplines", ajouter les sous-items
    if ($parent_id) {
        foreach ($disciplines as $discipline) {
            $item = new stdClass();
            $item->ID = 'discipline-' . $discipline->id;
            $item->db_id = 'discipline-' . $discipline->id;
            $item->title = $discipline->name;
            $item->url = home_url('/discipline?id=' . $discipline->id);
            $item->menu_order = 999;
            $item->menu_item_parent = $parent_id;
            $item->type = 'custom';
            $item->object = 'custom';
            $item->object_id = $discipline->id;
            $item->classes = array('menu-item-discipline');
            $item->target = '';
            $item->attr_title = $discipline->description;
            $item->description = '';
            $item->xfn = '';
            $item->status = '';
            
            $items_array[] = $item;
        }
    }
    
    return $items_array;
}
add_filter('wp_nav_menu_objects', 'sygasb_add_disciplines_to_menu', 10, 2);

/**
 * Ajouter la classe dropdown au parent Disciplines
 */
function sygasb_add_dropdown_class($classes, $item, $args) {
    if ($args->theme_location == 'primary') {
        // Si c'est l'item "Disciplines" parent
        if (stripos($item->title, 'Discipline') !== false && $item->menu_item_parent == '0') {
            $classes[] = 'dropdown';
        }
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'sygasb_add_dropdown_class', 10, 3);

/**
 * Modifier les attributs du lien parent pour le dropdown Bootstrap
 */
function sygasb_dropdown_link_attributes($atts, $item, $args) {
    if ($args->theme_location == 'primary') {
        // Si c'est l'item parent "Disciplines"
        if (stripos($item->title, 'Discipline') !== false && $item->menu_item_parent == '0') {
            $atts['class'] = 'nav-link dropdown-toggle';
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['role'] = 'button';
            $atts['aria-expanded'] = 'false';
            // Garder le lien vers la page Disciplines mais le dropdown fonctionne aussi
        }
        
        // Si c'est un sous-item (discipline)
        if ($item->menu_item_parent != '0') {
            $atts['class'] = 'dropdown-item';
        }
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'sygasb_dropdown_link_attributes', 10, 3);

/**
 * Ajouter la classe dropdown-menu aux sous-menus
 */
function sygasb_submenu_class($classes) {
    $classes[] = 'dropdown-menu';
    return $classes;
}
add_filter('nav_menu_submenu_css_class', 'sygasb_submenu_class');
