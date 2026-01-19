<?php
// admin.php - Panel d'administration sécurisé
session_start();

// Mot de passe admin (changez-le !)
$ADMIN_PASSWORD = 'motdepasse';

// Vérifier l'authentification
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
        if ($_POST['password'] === $ADMIN_PASSWORD) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $error = 'Mot de passe incorrect';
        }
    }
    
    // Afficher le formulaire de connexion
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Admin - Connexion</title>
        <style>
            body { 
                font-family: Arial; 
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .login-box {
                background: white;
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.3);
                width: 100%;
                max-width: 400px;
            }
            .login-box h2 {
                color: #7a1d3f;
                margin-bottom: 30px;
                text-align: center;
            }
            input[type="password"] {
                width: 100%;
                padding: 15px;
                border: 2px solid #ddd;
                border-radius: 8px;
                font-size: 16px;
                margin-bottom: 20px;
            }
            button {
                background: #7a1d3f;
                color: white;
                border: none;
                padding: 15px;
                width: 100%;
                border-radius: 8px;
                font-size: 16px;
                cursor: pointer;
            }
            .error {
                color: red;
                margin-bottom: 15px;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2>🔐 Accès Administrateur</h2>';
            
            if (isset($error)) {
                echo '<div class="error">' . htmlspecialchars($error) . '</div>';
            }
            
            echo '<form method="POST">
                <input type="password" name="password" placeholder="Mot de passe" required>
                <button type="submit">Se connecter</button>
            </form>
        </div>
    </body>
    </html>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Relais Express</title>
    <style>
        :root {
            --primary: #7a1d3f;
            --secondary: #9d2b53;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        
        body {
            background: #f5f5f5;
            color: #333;
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .admin-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-nav {
            background: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .nav-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .nav-btn {
            padding: 12px 25px;
            background: #f0f0f0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-btn.active {
            background: var(--primary);
            color: white;
        }
        
        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .content {
            padding: 0 25px 25px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .card h2 {
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #444;
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-download {
            background: #28a745;
            color: white;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-view {
            background: #007bff;
            color: white;
        }
        
        .log-content {
            background: #1e1e1e;
            color: #f0f0f0;
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            max-height: 500px;
            overflow-y: auto;
            margin-top: 20px;
        }
        
        .logout-btn {
            position: absolute;
            top: 25px;
            right: 25px;
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .nav-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>📊 Tableau de Bord - Relais Express</h1>
        <p>Gestion des commandes et statistiques</p>
        <a href="?logout=1" class="logout-btn">🚪 Déconnexion</a>
    </div>
    
    <div class="admin-nav">
        <div class="nav-buttons">
            <button class="nav-btn active" onclick="showSection('dashboard')">📈 Tableau de bord</button>
            <button class="nav-btn" onclick="showSection('commandes')">📦 Commandes</button>
            <button class="nav-btn" onclick="showSection('logs')">📋 Logs</button>
            <button class="nav-btn" onclick="showSection('telegram')">📱 Telegram</button>
            <button class="nav-btn" onclick="exportData()">📥 Exporter</button>
        </div>
    </div>
    
    <div class="content">
        <!-- Section Tableau de bord -->
        <div id="dashboard" class="section active">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Commandes</div>
                    <div class="stat-number" id="total-commandes">0</div>
                    <div class="stat-label">depuis le début</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #28a745, #20c997);">
                    <div class="stat-label">Commandes Aujourd'hui</div>
                    <div class="stat-number" id="today-commandes">0</div>
                    <div class="stat-label"><?php echo date('d/m/Y'); ?></div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #007bff, #17a2b8);">
                    <div class="stat-label">Telegram Envoyés</div>
                    <div class="stat-number" id="telegram-sent">0</div>
                    <div class="stat-label">notifications</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #6f42c1, #e83e8c);">
                    <div class="stat-label">Dernière Commande</div>
                    <div class="stat-number" id="last-commande">-</div>
                    <div class="stat-label" id="last-commande-time"></div>
                </div>
            </div>
            
            <div class="card">
                <h2>📈 Statistiques récentes</h2>
                <div id="chart-container" style="height: 300px;">
                    <p style="text-align: center; color: #666; padding: 50px;">
                        Graphique des commandes des 7 derniers jours
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Section Commandes -->
        <div id="commandes" class="section" style="display: none;">
            <div class="card">
                <h2>📦 Liste des Commandes</h2>
                <div style="margin-bottom: 20px;">
                    <input type="text" id="searchCommandes" placeholder="🔍 Rechercher une commande..." 
                           style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px;">
                </div>
                <div id="commandes-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Téléphone</th>
                                <th>Ville</th>
                                <th>Livraison</th>
                                <th>Telegram</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="commandes-body">
                            <!-- Les commandes seront chargées ici -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Section Logs -->
        <div id="logs" class="section" style="display: none;">
            <div class="card">
                <h2>📋 Logs du Système</h2>
                <div class="log-content" id="logs-content">
                    Chargement des logs...
                </div>
            </div>
        </div>
        
        <!-- Section Telegram -->
        <div id="telegram" class="section" style="display: none;">
            <div class="card">
                <h2>📱 Configuration Telegram</h2>
                <div style="margin-bottom: 30px;">
                    <h3>Statut de la connexion</h3>
                    <div id="telegram-status" style="padding: 15px; background: #e3f2fd; border-radius: 8px;">
                        Test en cours...
                    </div>
                </div>
                
                <div style="margin-bottom: 30px;">
                    <h3>Test d'envoi</h3>
                    <p>Envoyez un message de test à votre canal Telegram</p>
                    <button onclick="testTelegram()" style="padding: 12px 25px; background: #28a745; color: white; border: none; border-radius: 8px; cursor: pointer;">
                        🔔 Envoyer un test
                    </button>
                    <div id="test-result" style="margin-top: 15px;"></div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Navigation entre sections
        function showSection(sectionId) {
            // Cacher toutes les sections
            document.querySelectorAll('.section').forEach(section => {
                section.style.display = 'none';
            });
            
            // Désactiver tous les boutons
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Afficher la section sélectionnée
            document.getElementById(sectionId).style.display = 'block';
            
            // Activer le bouton correspondant
            event.target.classList.add('active');
            
            // Charger les données de la section
            loadSectionData(sectionId);
        }
        
        // Charger les données selon la section
        function loadSectionData(sectionId) {
            switch(sectionId) {
                case 'dashboard':
                    loadDashboard();
                    break;
                case 'commandes':
                    loadCommandes();
                    break;
                case 'logs':
                    loadLogs();
                    break;
                case 'telegram':
                    checkTelegramStatus();
                    break;
            }
        }
        
        // Charger le tableau de bord
        function loadDashboard() {
            fetch('admin-data.php?action=stats')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('total-commandes').textContent = data.total || 0;
                    document.getElementById('today-commandes').textContent = data.today || 0;
                    document.getElementById('telegram-sent').textContent = data.telegram_sent || 0;
                    document.getElementById('last-commande').textContent = data.last_id || '-';
                    document.getElementById('last-commande-time').textContent = data.last_time || '';
                });
        }
        
        // Charger les commandes
        function loadCommandes() {
            fetch('admin-data.php?action=commandes')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('commandes-body').innerHTML = html;
                });
        }
        
        // Charger les logs
        function loadLogs() {
            fetch('admin-data.php?action=logs')
                .then(response => response.text())
                .then(logs => {
                    document.getElementById('logs-content').textContent = logs;
                });
        }
        
        // Vérifier le statut Telegram
        function checkTelegramStatus() {
            fetch('admin-data.php?action=telegram-status')
                .then(response => response.json())
                .then(data => {
                    const statusDiv = document.getElementById('telegram-status');
                    if (data.connected) {
                        statusDiv.innerHTML = `
                            <div style="color: #155724; background: #d4edda; padding: 10px; border-radius: 6px;">
                                ✅ <strong>Connexion Telegram active</strong><br>
                                Bot: ${data.bot_name}<br>
                                Canal: ${data.channel_name}
                            </div>
                        `;
                    } else {
                        statusDiv.innerHTML = `
                            <div style="color: #721c24; background: #f8d7da; padding: 10px; border-radius: 6px;">
                                ❌ <strong>Connexion Telegram échouée</strong><br>
                                Erreur: ${data.error}
                            </div>
                        `;
                    }
                });
        }
        
        // Tester Telegram
        function testTelegram() {
            document.getElementById('test-result').innerHTML = 'Envoi en cours...';
            
            fetch('admin-data.php?action=test-telegram')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('test-result').innerHTML = `
                        <div style="padding: 15px; background: ${data.success ? '#d4edda' : '#f8d7da'}; 
                                   color: ${data.success ? '#155724' : '#721c24'}; border-radius: 8px;">
                            ${data.success ? '✅' : '❌'} ${data.message}
                        </div>
                    `;
                });
        }
        
        // Exporter les données
        function exportData() {
            window.open('admin-data.php?action=export-csv', '_blank');
        }
        
        // Recherche dans les commandes
        document.getElementById('searchCommandes').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#commandes-body tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
        
        // Déconnexion
        if (window.location.search.includes('logout=1')) {
            fetch('admin-data.php?action=logout')
                .then(() => {
                    window.location.href = 'admin.php';
                });
        }
        
        // Charger le tableau de bord au démarrage
        loadDashboard();
    </script>
</body>
</html>