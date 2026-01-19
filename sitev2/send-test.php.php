<?php
// send-test.php - Test d'envoi Telegram
$BOT_TOKEN = "8398476931:AAE-FkIuZ2ZE6VkGllj6661Sbeo5I837ks8";
$CHANNEL_ID = "-1003664111739";

header('Content-Type: application/json');

$message = "🔔 <b>TEST DE CONNEXION</b>\n";
$message .= "━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
$message .= "Ceci est un test depuis InfinityFree\n";
$message .= "Date: " . date('d/m/Y H:i:s') . "\n";
$message .= "Statut: ✅ Système opérationnel";

$url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
$postData = [
    'chat_id' => $CHANNEL_ID,
    'text' => $message,
    'parse_mode' => 'HTML',
    'disable_web_page_preview' => true
];

// Essayer cURL d'abord
if (function_exists('curl_init')) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($result !== false) {
        $response = json_decode($result, true);
        if ($response['ok'] ?? false) {
            echo json_encode([
                'success' => true,
                'message' => 'Test envoyé avec succès à Telegram (via cURL)'
            ]);
            exit;
        }
    }
}

// Fallback avec file_get_contents
$telegramUrl = $url . '?' . http_build_query($postData);
$result = @file_get_contents($telegramUrl, false, stream_context_create([
    'http' => ['timeout' => 10]
]));

if ($result !== false) {
    $response = json_decode($result, true);
    if ($response['ok'] ?? false) {
        echo json_encode([
            'success' => true,
            'message' => 'Test envoyé avec succès à Telegram (via file_get_contents)'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur Telegram: ' . ($response['description'] ?? 'Inconnue')
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Impossible de se connecter à Telegram'
    ]);
}
?>