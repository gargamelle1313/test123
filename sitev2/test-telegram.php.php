<?php
// test-telegram.php - Test de connexion Telegram
$BOT_TOKEN = "8398476931:AAE-FkIuZ2ZE6VkGllj6661Sbeo5I837ks8";
$CHANNEL_ID = "-1003664111739";

?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Telegram - Relais Express</title>
    <style>
        body { font-family: Arial; padding: 30px; max-width: 800px; margin: 0 auto; }
        .test-box { border: 2px solid #ddd; padding: 25px; margin: 20px 0; border-radius: 10px; }
        .success { border-color: #4CAF50; background: #f1f8e9; }
        .error { border-color: #f44336; background: #ffebee; }
        .test-btn { 
            background: #7a1d3f; 
            color: white; 
            padding: 15px 30px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 16px;
            margin: 10px 0;
        }
        pre { 
            background: #f5f5f5; 
            padding: 15px; 
            border-radius: 5px; 
            overflow-x: auto; 
        }
    </style>
</head>
<body>
    <h1>🔧 Test de Connexion Telegram</h1>
    
    <div class="test-box">
        <h3>Test 1 : Vérifier le bot</h3>
        <?php
        $url = "https://api.telegram.org/bot{$BOT_TOKEN}/getMe";
        $result = @file_get_contents($url);
        
        if ($result === false) {
            echo '<div class="error">❌ Impossible de se connecter à Telegram</div>';
        } else {
            $data = json_decode($result, true);
            if ($data['ok'] ?? false) {
                echo '<div class="success">✅ Bot connecté : ' . $data['result']['first_name'] . ' (@' . $data['result']['username'] . ')</div>';
                echo '<pre>' . json_encode($data, JSON_PRETTY_PRINT) . '</pre>';
            } else {
                echo '<div class="error">❌ Erreur : ' . ($data['description'] ?? 'Inconnue') . '</div>';
            }
        }
        ?>
    </div>
    
    <div class="test-box">
        <h3>Test 2 : Envoyer un message test</h3>
        <button class="test-btn" onclick="sendTest()">📤 Envoyer un test</button>
        <div id="test-result"></div>
    </div>
    
    <div class="test-box">
        <h3>Test 3 : Vérifier cURL</h3>
        <?php
        if (function_exists('curl_init')) {
            echo '<div class="success">✅ cURL est disponible</div>';
            
            // Tester cURL
            $ch = curl_init("https://api.telegram.org");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $test = curl_exec($ch);
            
            if ($test !== false) {
                echo '<div class="success">✅ Connexion Telegram via cURL fonctionne</div>';
            } else {
                echo '<div class="error">❌ cURL erreur : ' . curl_error($ch) . '</div>';
            }
            curl_close($ch);
        } else {
            echo '<div class="error">❌ cURL n\'est pas disponible</div>';
        }
        ?>
    </div>
    
    <div class="test-box">
        <h3>Test 4 : Vérifier file_get_contents</h3>
        <?php
        if (ini_get('allow_url_fopen')) {
            echo '<div class="success">✅ allow_url_fopen est activé</div>';
            
            $test = @file_get_contents("https://api.telegram.org", false, stream_context_create(['http' => ['timeout' => 5]]));
            if ($test !== false) {
                echo '<div class="success">✅ file_get_contents fonctionne avec Telegram</div>';
            } else {
                echo '<div class="error">❌ file_get_contents échoue</div>';
            }
        } else {
            echo '<div class="error">❌ allow_url_fopen est désactivé</div>';
        }
        ?>
    </div>
    
    <p style="margin-top: 30px;">
        <a href="index.php" style="color: #7a1d3f; font-weight: bold;">← Retour au formulaire</a> | 
        <a href="admin.php" style="color: #7a1d3f; font-weight: bold;">📊 Panel Admin</a>
    </p>
    
    <script>
    function sendTest() {
        document.getElementById('test-result').innerHTML = 'Envoi en cours...';
        
        fetch('send-test.php')
            .then(response => response.json())
            .then(data => {
                const resultDiv = document.getElementById('test-result');
                if (data.success) {
                    resultDiv.innerHTML = '<div class="success">✅ ' + data.message + '</div>';
                    resultDiv.innerHTML += '<p>Vérifiez votre canal Telegram @expressrelay</p>';
                } else {
                    resultDiv.innerHTML = '<div class="error">❌ ' + data.message + '</div>';
                }
            })
            .catch(error => {
                document.getElementById('test-result').innerHTML = '<div class="error">❌ Erreur : ' + error + '</div>';
            });
    }
    </script>
</body>
</html>