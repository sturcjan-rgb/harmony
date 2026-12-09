<?php
defined('ABSPATH') || exit;

/**
 * Typy obsahu.
 *
 * gym_trainer a gym_class převezmeme ze šablony GymEdge (stejné slugy = stejná data v databázi).
 * Registrujeme je až po ní (priorita 20) a jen pokud je nikdo jiný nezaregistroval,
 * takže dokud GymEdge Core běží, nic se nemění; po jeho odstranění data zůstanou dostupná.
 */
add_action('init', function () {
    if (!post_type_exists('gym_trainer')) {
        register_post_type('gym_trainer', [
            'labels' => [
                'name' => 'Trenéři',
                'singular_name' => 'Trenér',
                'add_new_item' => 'Přidat trenéra',
                'edit_item' => 'Upravit trenéra',
                'menu_name' => 'Trenéři',
            ],
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-groups',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
            'rewrite' => ['slug' => 'trainers'],
        ]);
    }

    if (!post_type_exists('gym_class')) {
        register_post_type('gym_class', [
            'labels' => [
                'name' => 'Lekce a služby',
                'singular_name' => 'Lekce',
                'add_new_item' => 'Přidat lekci',
                'edit_item' => 'Upravit lekci',
                'menu_name' => 'Lekce a služby',
            ],
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-heart',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
            'rewrite' => ['slug' => 'classes'],
        ]);
    }

    // Změny v rozvrhu – neveřejné, spravují se jen v administraci.
    register_post_type('harmony_change', [
        'labels' => [
            'name' => 'Změny a záskoky',
            'singular_name' => 'Změna',
            'add_new' => 'Nová změna',
            'add_new_item' => 'Nová změna v rozvrhu',
            'edit_item' => 'Upravit změnu',
            'all_items' => 'Změny a záskoky',
            'not_found' => 'Žádné změny.',
            'search_items' => 'Hledat změny',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => 'harmony',
        'show_in_rest' => false,
        'supports' => ['title'],
        'capability_type' => 'post',
        'capabilities' => ['create_posts' => HARMONY_CAP],
        'map_meta_cap' => true,
    ]);
}, 20);
