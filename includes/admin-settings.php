<?php
add_action('admin_menu', function() {
    add_menu_page('Brexil TTS', 'Brexil TTS', 'manage_options', 'brexil-tts', 'brexil_tts_settings_page', 'dashicons-megaphone');
});

function brexil_tts_settings_page() {
    if (isset($_POST['brexil_save_settings'])) {
        update_option('brexil_google_api_key', sanitize_text_field($_POST['brexil_google_key']));
        update_option('brexil_tts_enabled', isset($_POST['brexil_enabled']) ? '1' : '0');
        update_option('brexil_tts_speed', sanitize_text_field($_POST['brexil_speed']));
        update_option('brexil_voice_en', sanitize_text_field($_POST['brexil_voice_en']));
        update_option('brexil_voice_ar', sanitize_text_field($_POST['brexil_voice_ar']));
        echo '<div class="updated"><p>Brexil TTS Settings Updated!</p></div>';
    }

    $key = get_option('brexil_google_api_key');
    $enabled = get_option('brexil_tts_enabled', '1');
    $speed = get_option('brexil_tts_speed', '1.0');
    $voice_en = get_option('brexil_voice_en', 'en-US-Wavenet-D');
    $voice_ar = get_option('brexil_voice_ar', 'ar-XA-Wavenet-A');

    ?>
    <div class="wrap">
        <h1>Brexil Google TTS Settings</h1>
        <form method="post">
            <table class="form-table">
                <tr>
                    <th>Google API Key</th>
                    <td><input type="text" name="brexil_google_key" value="<?php echo esc_attr($key); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Enable Plugin</th>
                    <td><input type="checkbox" name="brexil_enabled" value="1" <?php checked(1, $enabled); ?>></td>
                </tr>
                <tr>
                    <th>Speaking Speed</th>
                    <td>
                        <input type="range" name="brexil_speed" min="0.5" max="2.0" step="0.1" value="<?php echo esc_attr($speed); ?>">
                        <span><?php echo $speed; ?>x</span>
                    </td>
                </tr>
                <tr>
                    <th>English Voice (Agent)</th>
                    <td>
                        <select name="brexil_voice_en">
                            <option value="en-US-Wavenet-D" <?php selected($voice_en, 'en-US-Wavenet-D'); ?>>Male (Wavenet D)</option>
                            <option value="en-US-Wavenet-C" <?php selected($voice_en, 'en-US-Wavenet-C'); ?>>Female (Wavenet C)</option>
                            <option value="en-US-Neural2-J" <?php selected($voice_en, 'en-US-Neural2-J'); ?>>Neural Premium (Male)</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Arabic Voice (Agent)</th>
                    <td>
                        <select name="brexil_voice_ar">
                            <option value="ar-XA-Wavenet-B" <?php selected($voice_ar, 'ar-XA-Wavenet-B'); ?>>Male (Wavenet B)</option>
                            <option value="ar-XA-Wavenet-A" <?php selected($voice_ar, 'ar-XA-Wavenet-A'); ?>>Female (Wavenet A)</option>
                        </select>
                    </td>
                </tr>
            </table>
            <input type="hidden" name="brexil_save_settings" value="1">
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}