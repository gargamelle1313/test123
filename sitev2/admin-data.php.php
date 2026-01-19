<?php
// admin-data.php - Backend pour le panel admin
session_start();

// Configuration
$BOT_TOKEN = "8398476931:AAE-FkIuZ2ZE6VkGllj6661Sbeo5I837ks8";
$CHANNEL_ID = "-1003664111739";

// Vérifier l'authentification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit;
}

// Traiter l'action demandée
$action = $_GET['action'] ?? 'stats';

switch ($action) {
    case 'stats':
        getStats();
        break;
        
    case 'commandes':
        getCommandes();
        break;
        
    case 'logs':
        getLogs();
        break;
        
    case 'telegram-status':
        checkTelegramStatus();
        break;
        
    case 'test-telegram':
        testTelegram();
        break;
        
    case 'export-csv':
        exportCSV();
        break;
        
    case 'logout':
        session_destroy();
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['error' => 'Action inconnue']);
}

// Fonctions

function getStats() {
    $stats = [
        'total' => 0,
        'today' => 0,
        'telegram_sent' => 0,
        'last_id' => 'Aucune',
        'last_time' => ''
    ];
    
    // Lire le fichier CSV
    if (file_exists('commandes.csv')) {
        $lines = file('commandes.csv');
        $stats['total'] = count($lines) - 1; // Moins l'en-tête
        
        // Compter les commandes d'aujourd'hui
        $today = date('Y-m-d');
        foreach ($lines as $index => $line) {
            if ($index === 0) continue; // Skip header
            
            $parts = str_getcsv($line, ';');
            if (count($parts) >= 2) {
                $date = $parts[1];
                if (strpos($date, $today) !== false) {
                    $stats['today']++;
                }
                
                // Dernière commande
                if ($index === count($lines) - 1) {
                    $stats['last_id'] = $parts[0];
                    $stats['last_time'] = $parts[1];
                }
                
                // Telegram envoyés
                if (isset($parts[11]) && strtoupper($parts[11]) === 'OUI') {
                    $stats['telegram_sent']++;
                }
            }
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($stats);
}

function getCommandes() {
    if (!file_exists('commandes.csv')) {
        echo '<tr><td colspan="8" style="text-align: center; padding: 20px;">Aucune commande</td></tr>';
        return;
    }
    
    $lines = file('commandes.csv');
    $output = '';
    
    // Inverser l'ordre pour avoir les plus récents en premier
    $lines = array_reverse($lines);
    
    foreach ($lines as $index => $line) {
        if ($index === 0 && count($lines) > 1) continue; // Skip header si ce n'est pas la seule ligne
        
        $parts = str_getcsv($line, ';');
        
        if (count($parts) >= 10) {
            $telegramBadge = (isset($parts[11]) && strtoupper($parts[11]) === 'OUI') 
                ? '<span class="badge badge-success">✓</span>' 
                : '<span class="badge badge-danger">✗</span>';
            
            $output .= '<tr>';
            $output .= '<td><strong>' . htmlspecialchars($parts[0]) . '</strong></td>';
            $output .= '<td>' . htmlspecialchars($parts[1]) . '</td>';
            $output .= '<td>' . htmlspecialchars($parts[3]) . ' ' . htmlspecialchars($parts[2]) . '</td>';
            $output .= '<td>' . htmlspecialchars($parts[5]) . '</td>';
            $output .= '<td>' . htmlspecialchars($parts[8]) . '</td>';
            $output .= '<td>' . htmlspecialchars($parts[10]) . '</td>';
            $output .= '<td>' . $telegramBadge . '</td>';
            $output .= '<td>';
            $output .= '<button class="btn btn-view" onclick="viewCommande(\'' . $parts[0] . '\')">👁</button> ';
            $output .= '<a href="commandes/' . $parts[0] . '.txt" download class="btn btn-download">📥</a>';
            $output .= '</td>';
            $output .= '</tr>';
        }
    }
    
    echo $output;
}

function getLogs() {
    $logs = '';
    
    // Log principal
    if (file_exists('commandes.log')) {
        $logs .= "=== COMMANDES.LOG ===\n";
        $logs .= file_get_contents('commandes.log') . "\n\n";
    }
    
    // Fichier CSV
    if (file_exists('commandes.csv')) {
        $logs .= "=== COMMANDES.CSV (dernières 10) ===\n";
        $lines = file('commandes.csv');
        $recent = array_slice($lines, -10);
        $logs .= implode('', $recent) . "\n\n";
    }
    
    // Vérifier l'espace disque
    $logs .= "=== SYSTÈME ===\n";
    $logs .= "Date: " . date('Y-m-d H:i:s') . "\n";
    $logs .= "Espace libre: " . round(disk_free_space('.') / (1024*1024), 2) . " MB\n";
    
    echo htmlspecialchars($logs);
}

function checkTelegramStatus() {
    global $BOT_TOKEN;
    
    $url = "https://api.telegram.org/bot{$BOT_TOKEN}/getMe";
    $result = @file_get_contents($url);
    
    if ($result === false) {
        echo json_encode([
            'connected' => false,
            'error' => 'Impossible de se connecter à Telegram'
        ]);
        return;
    }
    
    $data = json_decode($result, true);
    
    if ($data['ok'] ?? false) {
        echo json_encode([
            'connected' => true,
            'bot_name' => $data['result']['first_name'],
            'username' => '@' . $data['result']['username'],
            'channel_name' => '@expressrelay'
        ]);
    } else {
        echo json_encode([
            'connected' => false,
            'error' => $data['description'] ?? 'Erreur inconnue'
        ]);
    }
}

function testTelegram() {
    global $BOT_TOKEN, $CHANNEL_ID;
    
    $url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
    $postData = [
        'chat_id' => $CHANNEL_ID,
        'text' => '🔔 Test depuis le panel admin - ' . date('H:i:s'),
        'parse_mode' => 'HTML'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $result = curl_exec($ch);
    curl_close($ch);
    
    if ($result === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur de connexion'
        ]);
        return;
    }
    
    $response = json_decode($result, true);
    
    if ($response['ok'] ?? false) {
        echo json_encode([
            'success' => true,
            'message' => 'Test envoyé avec succès à @expressrelay'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur: ' . ($response['description'] ?? 'Inconnue')
        ]);
    }
}

function exportCSV() {
    if (!file_exists('commandes.csv')) {
        header('Content-Type: text/plain');
        echo "Aucune donnée à exporter";
        return;
    }
    
    $filename = 'commandes_relais_express_' . date('Y-m-d') . '.csv';
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    readfile('commandes.csv');
}
?>