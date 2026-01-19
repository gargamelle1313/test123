<?php
// send.php - VERSION OPTIMISÉE POUR INFINITYFREE
session_start();

// Activer les erreurs pour debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ============ CONFIGURATION TELEGRAM ============
$BOT_TOKEN = "8398476931:AAE-FkIuZ2ZE6VkGllj6661Sbeo5I837ks8";
$CHANNEL_ID = "-1003664111739"; // Votre canal @expressrelay
// ================================================

// 1. VALIDATION DES DONNÉES
$required = ['nom', 'prenom', 'email', 'telephone', 'adresse', 'cp', 'ville', 'pays'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Le champ ' . $field . ' est requis']);
        exit;
    }
}

// 2. NETTOYAGE DES DONNÉES
$commande = [
    'id' => 'CMD-' . date('ymd') . '-' . strtoupper(substr(md5(time()), 0, 6)),
    'date' => date('d/m/Y à H:i:s'),
    'nom' => htmlspecialchars(trim($_POST['nom']), ENT_QUOTES, 'UTF-8'),
    'prenom' => htmlspecialchars(trim($_POST['prenom']), ENT_QUOTES, 'UTF-8'),
    'email' => filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL),
    'telephone' => htmlspecialchars(trim($_POST['telephone']), ENT_QUOTES, 'UTF-8'),
    'adresse' => htmlspecialchars(trim($_POST['adresse']), ENT_QUOTES, 'UTF-8'),
    'cp' => htmlspecialchars(trim($_POST['cp']), ENT_QUOTES, 'UTF-8'),
    'ville' => htmlspecialchars(trim($_POST['ville']), ENT_QUOTES, 'UTF-8'),
    'pays' => htmlspecialchars(trim($_POST['pays']), ENT_QUOTES, 'UTF-8'),
    'livraison' => ($_POST['delivery_mode'] == 'home' ? 'Domicile 🏠' : 'Point relais 📦'),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
];

// Validation email
if (!filter_var($commande['email'], FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email invalide']);
    exit;
}

// 3. CRÉATION DU MESSAGE TELEGRAM
$telegramMsg = "🛒 <b>NOUVELLE COMMANDE</b> 🛒\n";
$telegramMsg .= str_repeat("═", 35) . "\n\n";
$telegramMsg .= "📋 <b>Référence :</b> <code>{$commande['id']}</code>\n";
$telegramMsg .= "📅 <b>Date :</b> {$commande['date']}\n\n";
$telegramMsg .= "👤 <b>CLIENT</b>\n";
$telegramMsg .= "├ <b>Nom :</b> {$commande['nom']}\n";
$telegramMsg .= "├ <b>Prénom :</b> {$commande['prenom']}\n";
$telegramMsg .= "├ <b>Email :</b> {$commande['email']}\n";
$telegramMsg .= "└ <b>Tél :</b> {$commande['telephone']}\n\n";
$telegramMsg .= "📍 <b>ADRESSE DE LIVRAISON</b>\n";
$telegramMsg .= "├ {$commande['adresse']}\n";
$telegramMsg .= "├ {$commande['cp']} {$commande['ville']}\n";
$telegramMsg .= "└ {$commande['pays']}\n\n";
$telegramMsg .= "🚚 <b>MODE DE LIVRAISON</b>\n";
$telegramMsg .= "└ {$commande['livraison']}\n\n";
$telegramMsg .= str_repeat("═", 35) . "\n";
$telegramMsg .= "🌐 IP: {$commande['ip']} • 🔗 " . $_SERVER['HTTP_HOST'];

// 4. ENVOI À TELEGRAM (InfinityFree autorise cURL)
$telegramSuccess = false;
$telegramResponse = '';

if (function_exists('curl_init')) {
    $url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
    $postData = [
        'chat_id' => $CHANNEL_ID,
        'text' => $telegramMsg,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($result !== false) {
        $response = json_decode($result, true);
        if (isset($response['ok']) && $response['ok'] === true) {
            $telegramSuccess = true;
            $telegramResponse = '✅ Message envoyé à Telegram';
        } else {
            $telegramResponse = '❌ Telegram: ' . ($response['description'] ?? 'Erreur inconnue');
        }
    } else {
        $telegramResponse = '❌ cURL erreur: ' . $curlError;
    }
} else {
    // Fallback pour file_get_contents
    $telegramUrl = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage?" . 
                  http_build_query([
                      'chat_id' => $CHANNEL_ID,
                      'text' => $telegramMsg,
                      'parse_mode' => 'HTML'
                  ]);
    
    $context = stream_context_create([
        'http' => ['timeout' => 10],
        'ssl' => ['verify_peer' => true]
    ]);
    
    $result = @file_get_contents($telegramUrl, false, $context);
    if ($result !== false) {
        $response = json_decode($result, true);
        $telegramSuccess = $response['ok'] ?? false;
        $telegramResponse = $telegramSuccess ? '✅ Telegram envoyé' : '❌ Échec Telegram';
    }
}

// 5. SAUVEGARDE LOCALE
// Créer le dossier commandes s'il n'existe pas
if (!is_dir('commandes')) {
    mkdir('commandes', 0755, true);
}

// Format texte pour log
$logEntry = date('Y-m-d H:i:s') . " | {$commande['id']} | ";
$logEntry .= "{$commande['prenom']} {$commande['nom']} | ";
$logEntry .= "{$commande['email']} | {$commande['telephone']} | ";
$logEntry .= preg_replace('/[^a-zA-Z]/', '', $commande['livraison']) . " | ";
$logEntry .= ($telegramSuccess ? 'TELEGRAM_OK' : 'TELEGRAM_FAIL') . "\n";

// Sauvegarder dans le fichier log principal
file_put_contents('commandes.log', $logEntry, FILE_APPEND);

// Sauvegarde détaillée dans un fichier séparé
$detailContent = "COMMANDE #{$commande['id']}\n";
$detailContent .= "Date: {$commande['date']}\n";
$detailContent .= "Statut Telegram: " . ($telegramSuccess ? 'ENVOYÉ' : 'ÉCHEC') . "\n";
$detailContent .= "Réponse: {$telegramResponse}\n";
$detailContent .= str_repeat("-", 40) . "\n";
$detailContent .= "CLIENT:\n";
$detailContent .= "  Nom: {$commande['nom']}\n";
$detailContent .= "  Prénom: {$commande['prenom']}\n";
$detailContent .= "  Email: {$commande['email']}\n";
$detailContent .= "  Téléphone: {$commande['telephone']}\n";
$detailContent .= "ADRESSE:\n";
$detailContent .= "  {$commande['adresse']}\n";
$detailContent .= "  {$commande['cp']} {$commande['ville']}\n";
$detailContent .= "  {$commande['pays']}\n";
$detailContent .= "LIVRAISON: {$commande['livraison']}\n";
$detailContent .= "IP: {$commande['ip']}\n";
$detailContent .= str_repeat("=", 40) . "\n\n";

file_put_contents("commandes/{$commande['id']}.txt", $detailContent);

// 6. SAUVEGARDE CSV (pour Excel)
$csvFile = 'commandes.csv';
$csvData = [
    $commande['id'],
    date('Y-m-d H:i:s'),
    $commande['nom'],
    $commande['prenom'],
    $commande['email'],
    $commande['telephone'],
    $commande['adresse'],
    $commande['cp'],
    $commande['ville'],
    $commande['pays'],
    str_replace(['🏠', '📦'], '', $commande['livraison']),
    $telegramSuccess ? 'OUI' : 'NON',
    $commande['ip']
];

if (!file_exists($csvFile)) {
    $headers = ['ID', 'Date', 'Nom', 'Prénom', 'Email', 'Téléphone', 'Adresse', 'CP', 'Ville', 'Pays', 'Livraison', 'Telegram', 'IP'];
    file_put_contents($csvFile, implode(';', $headers) . "\n");
}

file_put_contents($csvFile, '"' . implode('";"', $csvData) . '"' . "\n", FILE_APPEND);

// 7. RÉPONSE JSON
header('Content-Type: application/json');

$response = [
    'success' => true,
    'commande_id' => $commande['id'],
    'telegram' => $telegramSuccess ? 'sent' : 'failed',
    'telegram_response' => $telegramResponse,
    'saved_files' => [
        'log' => 'commandes.log',
        'detail' => "commandes/{$commande['id']}.txt",
        'csv' => 'commandes.csv'
    ]
];

if ($telegramSuccess) {
    $response['message'] = "✅ Commande #{$commande['id']} traitée avec succès !\n📱 Notification envoyée sur Telegram";
} else {
    $response['message'] = "✅ Commande #{$commande['id']} sauvegardée\n⚠️ " . $telegramResponse;
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>