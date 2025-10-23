<?php
function onepage_enqueue_scripts() {
  wp_enqueue_style('onepage-style', get_stylesheet_uri());
  wp_enqueue_script('onepage-script', get_template_directory_uri() . '/script.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'onepage_enqueue_scripts');
