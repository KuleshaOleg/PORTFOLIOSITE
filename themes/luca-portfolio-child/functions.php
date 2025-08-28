<?php
// Підключаємо стилі/скрипти дочірньої теми (з кеш-брейком по часу файлу)
function child_enqueue_assets() {
    // style.css дочірньої теми
    $child_css = get_stylesheet_directory() . '/style.css';
    if (file_exists($child_css)) {
        wp_enqueue_style(
            'child-style',
            get_stylesheet_uri(),
            [],
            filemtime($child_css)
        );
    }

    // Додатковий CSS
    $extra_css = get_stylesheet_directory() . '/assets/main.css';
    if (file_exists($extra_css)) {
        wp_enqueue_style(
            'child-extra',
            get_stylesheet_directory_uri() . '/assets/main.css',
            ['child-style'],
            filemtime($extra_css)
        );
    }

    // Додатковий JS (якщо є)
    $child_js = get_stylesheet_directory() . '/assets/main.js';
    if (file_exists($child_js)) {
        wp_enqueue_script(
            'child-js',
            get_stylesheet_directory_uri() . '/assets/main.js',
            [],
            filemtime($child_js),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'child_enqueue_assets', 20);