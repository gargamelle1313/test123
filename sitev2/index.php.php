<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Relais Express - Livraison</title>

<style>
:root {
    --main: #7a1d3f;
    --light: #faf3f6;
    --border: #dcdcdc;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px;
}

.container {
    max-width: 1000px;
    margin: 0 auto;
}

/* HEADER */
.header {
    background: white;
    border-radius: 15px 15px 0 0;
    padding: 25px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.header h1 {
    color: var(--main);
    font-size: 32px;
    margin-bottom: 10px;
}

.header p {
    color: #666;
    font-size: 16px;
}

/* CARD PRINCIPALE */
.main-card {
    background: white;
    border-radius: 0 0 15px 15px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

/* ÉTAPE */
.step {
    text-align: center;
    color: var(--main);
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--light);
}

/* OPTIONS LIVRAISON */
.delivery-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.option {
    border: 2px solid var(--border);
    border-radius: 12px;
    padding: 25px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
}

.option:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(122, 29, 63, 0.1);
    border-color: var(--main);
}

.option.selected {
    border-color: var(--main);
    background: var(--light);
    box-shadow: 0 5px 15px rgba(122, 29, 63, 0.1);
}

.option-icon {
    font-size: 40px;
    margin-bottom: 15px;
    display: block;
}

.option strong {
    display: block;
    font-size: 18px;
    color: #333;
    margin-bottom: 8px;
}

.option span {
    color: #666;
    font-size: 14px;
}

/* ERREUR */
.error-message {
    display: none;
    background: #fee;
    color: #c00;
    padding: 15px;
    border-radius: 8px;
    margin: 20px 0;
    border-left: 4px solid #c00;
}

/* FORMULAIRE */
.form-section h2 {
    color: #333;
    margin: 30px 0 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--light);
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #444;
}

.form-group input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 16px;
    transition: border 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: var(--main);
    box-shadow: 0 0 0 3px rgba(122, 29, 63, 0.1);
}

.form-group input.error {
    border-color: #c00;
}

/* BOUTON */
.submit-btn {
    background: linear-gradient(135deg, var(--main) 0%, #9d2b53 100%);
    color: white;
    border: none;
    padding: 18px 40px;
    font-size: 18px;
    font-weight: bold;
    border-radius: 50px;
    cursor: pointer;
    width: 100%;
    margin-top: 30px;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(122, 29, 63, 0.3);
}

.submit-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

/* LOADING */
.loading-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.95);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.spinner {
    border: 5px solid #f3f3f3;
    border-top: 5px solid var(--main);
    border-radius: 50%;
    width: 60px;
    height: 60px;
    animation: spin 1s linear infinite;
    margin-bottom: 20px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .main-card {
        padding: 25px;
    }
    
    .header {
        padding: 20px;
    }
    
    .header h1 {
        font-size: 26px;
    }
    
    .delivery-options {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loading">
    <div class="spinner"></div>
    <h3 style="margin-top: 20px; color: var(--main);">Envoi en cours...</h3>
    <p style="color: #666; margin-top: 10px;">Veuillez patienter</p>
</div>

<div class="container">
    <!-- Header -->
    <div class="header">
        <h1>🚚 Relais Express</h1>
        <p>Livraison rapide et sécurisée partout en France</p>
    </div>

    <!-- Card principale -->
    <div class="main-card">
        <!-- Étape -->
        <div class="step">
            Étape 2 sur 3 – Choisissez votre mode de livraison
        </div>

        <!-- Options livraison -->
        <h2 style="color: #333; margin-bottom: 20px;">📦 Mode de livraison</h2>
        <div class="delivery-options">
            <div class="option" id="relay" onclick="selectDelivery('relay')">
                <span class="option-icon">📦</span>
                <strong>Point Relais</strong>
                <span>3 à 5 jours ouvrés • 3,99€</span>
            </div>

            <div class="option" id="home" onclick="selectDelivery('home')">
                <span class="option-icon">🏠</span>
                <strong>Livraison à Domicile</strong>
                <span>2 à 3 jours ouvrés • 5,99€</span>
            </div>
        </div>

        <!-- Message d'erreur -->
        <div class="error-message" id="errorMessage">
            ⚠️ Le service Point Relais est temporairement indisponible dans votre région.
            Veuillez sélectionner la livraison à domicile.
        </div>

        <!-- Formulaire -->
        <div class="form-section">
            <h2>👤 Vos informations</h2>
            
            <form id="deliveryForm" method="POST">
                <input type="hidden" name="delivery_mode" id="deliveryMode" value="home">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" id="prenom" name="prenom" required>
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="telephone">Téléphone *</label>
                        <input type="tel" id="telephone" name="telephone" required>
                    </div>
                </div>
                
                <h2 style="margin-top: 40px;">📍 Adresse de livraison</h2>
                
                <div class="form-group">
                    <label for="adresse">Adresse *</label>
                    <input type="text" id="adresse" name="adresse" required>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="cp">Code postal *</label>
                        <input type="text" id="cp" name="cp" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="ville">Ville *</label>
                        <input type="text" id="ville" name="ville" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="pays">Pays *</label>
                        <input type="text" id="pays" name="pays" value="France" required>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn" onclick="submitForm(event)">
                    <span>Continuer</span>
                    <span>→</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
// Variables
let selectedDelivery = 'home';

// Sélection du mode de livraison
function selectDelivery(mode) {
    selectedDelivery = mode;
    document.getElementById('deliveryMode').value = mode;
    
    // Mettre à jour l'UI
    document.getElementById('relay').classList.remove('selected');
    document.getElementById('home').classList.remove('selected');
    document.getElementById(mode).classList.add('selected');
    
    // Cacher l'erreur si relais sélectionné
    if (mode === 'relay') {
        document.getElementById('errorMessage').style.display = 'block';
    } else {
        document.getElementById('errorMessage').style.display = 'none';
    }
}

// Validation du formulaire
function validateForm() {
    let isValid = true;
    const inputs = document.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('error');
            isValid = false;
        } else {
            input.classList.remove('error');
        }
    });
    
    return isValid;
}

// Soumission du formulaire
function submitForm(event) {
    event.preventDefault();
    
    if (!validateForm()) {
        alert('Veuillez remplir tous les champs obligatoires (*)');
        return;
    }
    
    // Afficher le loading
    document.getElementById('loading').style.display = 'flex';
    
    // Préparer les données
    const formData = new FormData(document.getElementById('deliveryForm'));
    
    // Envoyer les données
    fetch('send.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Cacher le loading
        document.getElementById('loading').style.display = 'none';
        
        if (data.success) {
            // Afficher le message de succès
            let message = data.message + '\n\n';
            message += '📦 Référence : ' + data.commande_id;
            
            if (data.telegram === 'sent') {
                message += '\n📱 Notification envoyée sur Telegram';
            }
            
            alert(message);
            
            // Rediriger après 1.5 secondes
            setTimeout(() => {
                window.location.href = 'merci.php?id=' + data.commande_id;
            }, 1500);
        } else {
            alert('Erreur : ' + (data.message || 'Une erreur est survenue'));
        }
    })
    .catch(error => {
        document.getElementById('loading').style.display = 'none';
        alert('Erreur réseau. Veuillez réessayer.');
        console.error('Erreur:', error);
    });
}

// Initialisation
window.onload = function() {
    selectDelivery('home');
    
    // Ajouter les événements pour la validation en temps réel
    document.querySelectorAll('input[required]').forEach(input => {
        input.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('error');
            } else {
                this.classList.remove('error');
            }
        });
    });
};
</script>

</body>
</html>