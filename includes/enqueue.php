<?php

// Enqueue frontend styles and scripts

add_action('wp_enqueue_scripts', function() use ($plugin) {

  $url = $plugin->url;
  $version = $plugin->version;

  wp_enqueue_style(
    'jaydash-instructordeck',
    $url . 'assets/build/jaydash-instructordeck.min.css',
    [],
    $version
  );

  wp_enqueue_script(
    'jaydash-instructordeck',
    $url . 'assets/build/jaydash-instructordeck.min.js',
    ['jquery'],
    $version
  );

});
