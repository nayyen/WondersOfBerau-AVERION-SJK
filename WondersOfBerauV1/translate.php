<?php

header('Content-Type: application/json');

require_once 'config.php';

define('DEEPL_API_KEY', '5302a298-1540-4a19-872a-cc81a880ea94:fx');

function isTranslatorEnabled()
{
    global $conn;
    $query = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = 'translator_enabled'");
    if ($query && mysqli_num_rows($query) > 0) {
        $setting = mysqli_fetch_assoc($query);
        return $setting['setting_value'] == '1';
    }
    return true;
}

/**
 * 
 * @param string $text
 * @param string $targetLang
 * @param string $sourceLang 
 * @return array
 */
function translateText($text, $targetLang, $sourceLang = '')
{
    $url = 'https://api-free.deepl.com/v2/translate';

    $data = array(
        'auth_key' => DEEPL_API_KEY,
        'text' => $text,
        'target_lang' => strtoupper($targetLang)
    );

    if (!empty($sourceLang)) {
        $data['source_lang'] = strtoupper($sourceLang);
    }

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return array('error' => 'cURL Error: ' . $error);
    }

    if ($httpCode !== 200) {
        return array('error' => 'HTTP Error: ' . $httpCode, 'response' => $response);
    }

    $result = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return array('error' => 'JSON Parse Error: ' . json_last_error_msg());
    }

    return $result;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isTranslatorEnabled()) {
        echo json_encode(array(
            'success' => false,
            'error' => 'Fitur penerjemah bahasa saat ini dinonaktifkan oleh administrator',
            'disabled' => true
        ));
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['text']) || !isset($input['target_lang'])) {
        echo json_encode(array(
            'success' => false,
            'error' => 'Parameter text dan target_lang wajib diisi'
        ));
        exit;
    }

    $text = $input['text'];
    $targetLang = $input['target_lang'];
    $sourceLang = isset($input['source_lang']) ? $input['source_lang'] : '';

    $langMap = array(
        'id' => 'ID',
        'en' => 'EN',
        'ja' => 'JA',
        'ko' => 'KO',
        'zh' => 'ZH',
        'es' => 'ES',
        'fr' => 'FR',
        'de' => 'DE'
    );

    $targetLang = isset($langMap[$targetLang]) ? $langMap[$targetLang] : strtoupper($targetLang);

    $result = translateText($text, $targetLang, $sourceLang);

    if (isset($result['error'])) {
        echo json_encode(array(
            'success' => false,
            'error' => $result['error'],
            'details' => isset($result['response']) ? $result['response'] : null
        ));
    } else if (isset($result['translations']) && count($result['translations']) > 0) {
        echo json_encode(array(
            'success' => true,
            'translated_text' => $result['translations'][0]['text'],
            'detected_source_language' => isset($result['translations'][0]['detected_source_language'])
                ? $result['translations'][0]['detected_source_language']
                : null
        ));
    } else {
        echo json_encode(array(
            'success' => false,
            'error' => 'Terjemahan gagal, response tidak valid',
            'response' => $result
        ));
    }
} else {
    echo json_encode(array(
        'success' => false,
        'error' => 'Method not allowed. Use POST request.'
    ));
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['check_status'])) {
    echo json_encode(array(
        'enabled' => isTranslatorEnabled()
    ));
    exit;
}
?>