<?php
add_action('wp_ajax_brexil_speak', 'brexil_handle_tts');
add_action('wp_ajax_nopriv_brexil_speak', 'brexil_handle_tts');

function brexil_handle_tts() {
    check_ajax_referer('brexil_tts_nonce', 'nonce');
    
    $text = $_POST['text'];
    $target_lang = $_POST['lang']; // 'en-US' or 'ar-XA'
    $do_translate = $_POST['translate'] === 'true'; 
    
    $api_key = get_option('brexil_google_api_key');
    if (!$api_key) wp_send_json_error('API Key missing');

    // STEP 1: TRANSLATE IF NEEDED
    if ($do_translate) {
        $trans_url = "https://translation.googleapis.com/language/translate/v2?key=" . $api_key;
        $iso_lang = ($target_lang == 'ar-XA') ? 'ar' : 'en';
        
        $trans_res = wp_remote_post($trans_url, [
            'body' => ['q' => $text, 'target' => $iso_lang]
        ]);
        
        $trans_data = json_decode(wp_remote_retrieve_body($trans_res), true);
        if (!empty($trans_data['data']['translations'][0]['translatedText'])) {
            $text = html_entity_decode($trans_data['data']['translations'][0]['translatedText']);
        }
    }

    // STEP 2: GENERATE SPEECH (Using the speed and voice settings)
    $speed = (float) get_option('brexil_tts_speed', '1.0');
    $voice_name = ($target_lang == 'ar-XA') ? get_option('brexil_voice_ar') : get_option('brexil_voice_en');

    $tts_url = "https://texttospeech.googleapis.com/v1/text:synthesize?key=" . $api_key;
    $tts_body = json_encode([
        'input' => ['text' => $text],
        'voice' => ['languageCode' => $target_lang, 'name' => $voice_name],
        'audioConfig' => ['audioEncoding' => 'MP3', 'speakingRate' => $speed]
    ]);

    $response = wp_remote_post($tts_url, [
        'headers' => ['Content-Type' => 'application/json'],
        'body'    => $tts_body
    ]);

    $data = json_decode(wp_remote_retrieve_body($response));
    wp_send_json($data);
}