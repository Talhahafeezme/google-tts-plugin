<?php
/**
 * Plugin Name: Brexil Google TTS
 * Description: High-quality Google Cloud Text-to-Speech for Elementor with selection highlight.
 * Version: 1.1
 * Author: Brexil
 */

if (!defined('ABSPATH')) exit;

define('BREXIL_TTS_PATH', plugin_dir_path(__FILE__));
define('BREXIL_TTS_URL', plugin_dir_url(__FILE__));

require_once BREXIL_TTS_PATH . 'includes/admin-settings.php';
require_once BREXIL_TTS_PATH . 'includes/api-handler.php';

add_action('wp_enqueue_scripts', function() {
    // Check if the admin enabled the plugin
    if (get_option('brexil_tts_enabled', '1') !== '1') return;

    wp_enqueue_style('brexil-tts-css', BREXIL_TTS_URL . 'assets/tts-style.css');
    wp_enqueue_script('brexil-tts-js', BREXIL_TTS_URL . 'assets/tts-script.js', array('jquery'), '1.1', true);
    
    wp_localize_script('brexil-tts-js', 'brexilSettings', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('brexil_tts_nonce')
    ));
});