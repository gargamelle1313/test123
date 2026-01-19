<?php
$commande_id = $_GET['id'] ?? 'CMD-' . date('ymd-His') . rand(100, 999);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande Confirmée - Relais Express</title>
    <style>
        :root {
            --primary: #7a1d3f;
            --secondary: #9d2b53;
            --success: #4CAF50;
            --light: #f8f9fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .success-container {
            background: white;
            border-radius: 20px;
            padding: 50px;
            max-width: 700px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            text-align: center;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-icon {
            font-size: 100px;
            color: var(--success);
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        h1 {
            color: var(--primary);
            font-size: 36px;
            margin-bottom: 15px;
        }
        
        .subtitle {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
        }
        
        .reference-box {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 30px 0;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 10px 20px rgba(122, 29, 63, 0.3);
        }
        
        .telegram-notice {
            background: #E3F2FD;
            border: 2px solid #2196F3;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
        }
        
        .telegram-notice h3 {
            color: #0D47A1;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .steps-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        
        .step {
            background: var(--light);
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            transition: transform 0.3s;
        }
        
        .step:hover {
            transform: translateY(-5px);
        }
        
        .step-number {
            background: var(--primary);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-weight: bold;
            font-size: 20px;
        }
        
        .step h4 {
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .contact-info {
            background: #FFF3E0;
            border-radius: 12px;
            padding: 25px;
            margin: 30px 0;
            border-left: 5px solid #FF9800;
        }
        
        .contact-info h3 {
            color: #E65100;
            margin-bottom: 15px;
        }
        
        .btn-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 16px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        @media (max-width: 768px) {
            .success-container {
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            .steps-container {
                grid-template-columns: 1fr;
            }
            
            .btn-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✅</div>
        
        <h1>🎉 Commande Confirmée !</h1>
        <p class="subtitle">Votre commande a été enregistrée avec succès</p>
        
        <div class="reference-box">
            📦 Référence : <?php echo htmlspecialchars($commande_id); ?>
        </div>
        
        <div class="telegram-notice">
            <h3>📱 <span>Notification Telegram</span></h3>
            <p>Votre commande a été publiée sur notre canal Telegram <strong>@expressrelay</strong>.</p>
            <p style="margin-top: 10px; color: #0D47A1; font-weight: bold;">✅ Notre équipe a été notifiée en temps réel</p>
        </div>
        
        <div class="steps-container">
            <div class="step">
                <div class="step-number">1</div>
                <h4>Confirmation</h4>
                <p>Email envoyé sous 24h</p>
            </div>
            
            <div class="step">
                <div class="step-number">2</div>
                <h4>Préparation</h4>
                <p>Colis en cours de préparation</p>
            </div>
            
            <div class="step">
                <div class="step-number">3</div>
                <h4>Livraison</h4>
                <p>Suivi en temps réel</p>
            </div>
        </div>
        
        <div class="contact-info">
            <h3>📞 Besoin d'aide ?</h3>
            <p>Notre équipe est à votre disposition :</p>
            <p style="margin-top: 10px;">
                <strong>📧 Email :</strong> support@relais-express.com<br>
                <strong>📞 Téléphone :</strong> 01 23 45 67 89<br>
                <strong>🕒 Horaires :</strong> 9h-18h du lundi au vendredi
            </p>
        </div>
        
        <div class="btn-container">
            <a href="index.php" class="btn btn-primary">
                <span>↻ Nouvelle commande</span>
            </a>
            
            <a href="admin.php" class="btn btn-secondary">
                <span>📊 Voir les commandes</span>
            </a>
        </div>
        
        <p style="margin-top: 30px; color: #666; font-size: 14px;">
            Merci pour votre confiance !<br>
            L'équipe Relais Express
        </p>
    </div>
    
    <script>
        // Animation supplémentaire
        setTimeout(() => {
            const icon = document.querySelector('.success-icon');
            icon.innerHTML = '🚚';
            setTimeout(() => {
                icon.innerHTML = '✅';
            }, 1000);
        }, 2000);
        
        // Confetti effect
        setTimeout(() => {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
        }, 500);
    </script>
    
    <!-- Confetti library -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
</body>
</html>