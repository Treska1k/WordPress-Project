<?php

//подключение стилей
function plate_date_enqueue_styles() {
    // создание стилей
    wp_register_style('reset', get_template_directory_uri() . '/css/reset.css', array(), '1.0');
    wp_register_style('base', get_template_directory_uri() . '/css/base.css', array('reset'), '1.0');
    wp_register_style('header', get_template_directory_uri() . '/css/header.css', array('base'), '1.0');
    wp_register_style('footer', get_template_directory_uri() . '/css/footer.css', array('base'), '1.0');
    wp_register_style('front-page', get_template_directory_uri() . '/css/front-page.css', array('base'), '1.0');
    wp_register_style('archive-services', get_template_directory_uri() . '/css/archive-services.css', array('base'), '1.0');
    wp_register_style('single-services', get_template_directory_uri() . '/css/single-services.css', array('base'), '1.0');
    wp_register_style('archive-news', get_template_directory_uri() . '/css/archive-news.css', array('base'), '1.0');
    wp_register_style('single-news', get_template_directory_uri() . '/css/single-news.css', array('base'), '1.0');
    wp_register_style('contacts', get_template_directory_uri() . '/css/contacts.css', array('base'), '1.0');
    wp_register_style('service-card', get_template_directory_uri() . '/css/service-card.css', array('base'), '1.0');
    
    // шрифты
    wp_register_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Playfair+Display:wght@700&display=swap', array(), null);
    
    // подключение основных стилей
    wp_enqueue_style('reset');
    wp_enqueue_style('base');
    wp_enqueue_style('header');
    wp_enqueue_style('footer');
    wp_enqueue_style('google-fonts');
    
    //подключение стилей страниц
    if (is_front_page()) {
        wp_enqueue_style('front-page');
        wp_enqueue_style('service-card');
    }

    if (is_post_type_archive('services')) {
        wp_enqueue_style('archive-services');
        wp_enqueue_style('service-card'); 
    } elseif (is_singular('services')) {
        wp_enqueue_style('single-services');
    }

    if (is_post_type_archive('news')) {
        wp_enqueue_style('archive-news');
    } elseif (is_singular('news')) {
        wp_enqueue_style('single-news');
    }
    
    if (is_page_template('page-contacts.php') || is_page('contacts')) {
        wp_enqueue_style('contacts');
    }
    
    //style.css
    wp_enqueue_style('plate-date-style', get_stylesheet_uri(), array('base'), '1.0');
}
add_action('wp_enqueue_scripts', 'plate_date_enqueue_styles'); //выполнение при подключении стилей

//настройки темы 
function plate_date_setup() {
    add_theme_support('title-tag'); //автоматический title
    add_theme_support('post-thumbnails'); //поддержка миниатюр 
}
add_action('after_setup_theme', 'plate_date_setup'); // выполнение после загрузки темы

//записи услуги
function plate_date_register_services() {
    $labels = array( // массив текстовых меток
        'name'               => __('Услуги', 'plate-date'),
        'singular_name'      => __('Услуга', 'plate-date'),
        'menu_name'          => __('Услуги', 'plate-date'),
        'name_admin_bar'     => __('Услуга', 'plate-date'),
        'add_new'            => __('Добавить услугу', 'plate-date'),
        'add_new_item'       => __('Добавить новую услугу', 'plate-date'),
        'new_item'           => __('Новая услуга', 'plate-date'),
        'edit_item'          => __('Редактировать услугу', 'plate-date'),
        'view_item'          => __('Просмотреть услугу', 'plate-date'),
        'all_items'          => __('Все услуги', 'plate-date'),
        'search_items'       => __('Искать услуги', 'plate-date'),
        'parent_item_colon'  => __('Родительская услуга:', 'plate-date'),
        'not_found'          => __('Услуг не найдено.', 'plate-date'),
        'not_found_in_trash' => __('В корзине услуг не найдено.', 'plate-date')
    );

    $args = array( // массив параметров
        'labels'             => $labels, 
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'services'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-food',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'), 
        'show_in_rest'       => true,
        'taxonomies'         => array(), 
    );

    register_post_type('services', $args);
}
add_action('init', 'plate_date_register_services');

// регистрация типа записи "Новости" 

function plate_date_register_news_post_type() {
    $labels = array(
        'name'               => __('Новости', 'plate-date'),
        'singular_name'      => __('Новость', 'plate-date'),
        'menu_name'          => __('Новости', 'plate-date'),
        'add_new'            => __('Добавить новость', 'plate-date'),
        'add_new_item'       => __('Добавить новую новость', 'plate-date'),
        'edit_item'          => __('Редактировать новость', 'plate-date'),
        'all_items'          => __('Все новости', 'plate-date'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'news'),
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-megaphone',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'), // Только самое необходимое
        'show_in_rest'       => true,
    );

    register_post_type('news', $args);
}
add_action('init', 'plate_date_register_news_post_type');


//при активации темы

function plate_date_activation() {
    plate_date_register_services();
    plate_date_register_news_post_type();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'plate_date_activation'); //выполняется при активации темы


add_action('pre_get_posts', function($query) { //для сортировки новостей по дате
    if (!is_admin() && $query->is_main_query()) {
        // для архива кастомного типа новости
        if (is_post_type_archive('news')) {
            $query->set('meta_key', 'news_date');
            $query->set('orderby', 'meta_value');
            $query->set('order', 'DESC');
            $query->set('meta_type', 'DATE');
        }
    }
});
?>