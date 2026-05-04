<?php
// Configuration WhatsApp - Twilio API
// Compte Twilio de Dieynaba GP Holding

define('TWILIO_ACCOUNT_SID', 'AC8c478e995a892c467dce41d33f10c648');
define('TWILIO_AUTH_TOKEN', 'bf30e342cfa63a38993a4bd8e15eff21');
define('TWILIO_WHATSAPP_NUMBER', 'whatsapp:+14155238886');

// Numéro de test (Sénégal) - Pour vérifier les messages
define('TEST_RECIPIENT_NUMBER', 'whatsapp:+221776542803');

// Numéros par défaut pour les tests
define('DEFAULT_EXPEDITEUR_NUMBER', '+221776542803');
define('DEFAULT_DESTINATAIRE_NUMBER', '+221776542803');

function sendWhatsAppMessage($to, $message) {
    // Nettoyer le numéro
    $to = ltrim($to, '+');
    if (substr($to, 0, 2) === '221') {
        $to = '221' . ltrim($to, '221');
    } elseif (substr($to, 0, 2) !== '33') {
        $to = '33' . $to;
    }
    $to = 'whatsapp:+' . $to;
    
    $url = 'https://api.twilio.com/2010-04-01/Accounts/' . TWILIO_ACCOUNT_SID . '/Messages.json';
    
    $postData = [
        'To' => $to,
        'From' => TWILIO_WHATSAPP_NUMBER,
        'Body' => $message
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_USERPWD, TWILIO_ACCOUNT_SID . ':' . TWILIO_AUTH_TOKEN);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return [
        'success' => $http_code === 201,
        'http_code' => $http_code,
        'response' => json_decode($response, true),
        'error' => $error
    ];
}

function sendQRCodeMessage($to, $qr_url, $numero_suivi, $nom_client, $type = 'destinataire', $statut = 'enregistre', $depart = '', $arrivee = '') {
    // Formatage avec des emojis et une meilleure structure
    $emoji = [
        'colis' => '📦',
        'avion' => '✈️',
        'check' => '✅',
        'warning' => '⚠️',
        'gps' => '📍',
        'qr' => '📱',
        'whatsapp' => '💬',
        'calendrier' => '📅'
    ];
    
    if ($type == 'expediteur') {
        // Message pour l'EXPEDITEUR
        $message = "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏢 *DIEYNABA GP HOLDING*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Bonjour *{$nom_client}* 👋,\n\n";
        $message .= "{$emoji['colis']} *CONFIRMATION D'EXPEDITION*\n";
        $message .= "────────────────────────\n";
        $message .= "🔹 N° de suivi : `{$numero_suivi}`\n";
        $message .= "🔹 Statut : *{$statut}* " . ($statut == 'depart' ? $emoji['avion'] : '') . "\n";
        $message .= "🔹 Poids : {$colis['poids_kg']} kg\n";
        if ($depart) $message .= "🔹 Départ : {$depart}\n";
        if ($arrivee) $message .= "🔹 Destination : {$arrivee}\n\n";
        
        $message .= "{$emoji['qr']} *QR CODE DE SUIVI*\n";
        $message .= "────────────────────────\n";
        $message .= "{$qr_url}\n\n";
        
        $message .= "{$emoji['gps']} *LIEN DIRECT*\n";
        $message .= "────────────────────────\n";
        $message .= "http://127.0.0.1:8000/suivi.php?numero={$numero_suivi}\n\n";
        
        $message .= "{$emoji['whatsapp']} *RESTEZ INFORME*\n";
        $message .= "────────────────────────\n";
        $message .= "Vous recevrez une notification à chaque étape de votre colis.\n\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "Merci de votre confiance !\n";
        $message .= "_Dieynaba GP Holding - Le pont entre l'Afrique et l'Europe_";
        
    } else {
        // Message pour le DESTINATAIRE
        $message = "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🎁 *DIEYNABA GP HOLDING*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Bonjour *{$nom_client}* 👋,\n\n";
        $message .= "{$emoji['colis']} *NOUVEAU COLIS A RECEVOIR*\n";
        $message .= "────────────────────────\n";
        $message .= "🔹 N° de suivi : `{$numero_suivi}`\n";
        $message .= "🔹 Statut : *{$statut}*\n\n";
        
        $message .= "{$emoji['qr']} *QR CODE DE SUIVI*\n";
        $message .= "────────────────────────\n";
        $message .= "Scannez le code QR pour voir la position en temps réel :\n";
        $message .= "{$qr_url}\n\n";
        
        $message .= "{$emoji['gps']} *LIEN DE SUIVI*\n";
        $message .= "────────────────────────\n";
        $message .= "http://127.0.0.1:8000/suivi.php?numero={$numero_suivi}\n\n";
        
        $message .= "{$emoji['whatsapp']} *SERVICE CLIENT*\n";
        $message .= "────────────────────────\n";
        $message .= "📞 France : +33 7 58 68 63 48\n";
        $message .= "📞 Sénégal : +221 33 888 88 88\n\n";
        
        $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "Préparez-vous à recevoir votre colis !\n";
        $message .= "_Dieynaba GP Holding - Livraison express_";
    }
    
    return sendWhatsAppMessage($to, $message);
}

// Fonction pour les notifications de changement de statut (design amélioré)
function sendStatusNotification($to, $numero_suivi, $nouveau_statut, $nom_client, $type = 'destinataire') {
    $emoji = [
        'enregistre' => '📝',
        'depart' => '✈️',
        'transit' => '🚚',
        'arrivee' => '🛬',
        'livre' => '✅'
    ];
    
    $icone = $emoji[$nouveau_statut] ?? '📦';
    
    $message = "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $message .= "🏢 *DIEYNABA GP HOLDING*\n";
    $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    $message .= "Bonjour *{$nom_client}* 👋,\n\n";
    $message .= "{$icone} *MISE A JOUR DE VOTRE COLIS*\n";
    $message .= "────────────────────────\n";
    $message .= "🔹 N° : `{$numero_suivi}`\n";
    $message .= "🔹 Statut : *{$nouveau_statut}* {$icone}\n\n";
    
    if ($nouveau_statut == 'depart') {
        $message .= "{$emoji['avion']} Votre colis a pris son envol !\n\n";
    } elseif ($nouveau_statut == 'arrivee') {
        $message .= "{$emoji['check']} Votre colis est arrivé en France !\n";
        $message .= "Il sera traité par nos équipes sous 24h.\n\n";
    } elseif ($nouveau_statut == 'livre') {
        $message .= "{$emoji['check']} *LIVRAISON EFFECTUEE !*\n";
        $message .= "Merci d'avoir choisi Dieynaba GP Holding.\n\n";
    }
    
    $message .= "{$emoji['gps']} *SUIVI EN TEMPS REEL*\n";
    $message .= "────────────────────────\n";
    $message .= "http://127.0.0.1:8000/suivi.php?numero={$numero_suivi}\n\n";
    
    $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $message .= "_Message automatique - Dieynaba GP Holding_";
    
    return sendWhatsAppMessage($to, $message);
}

echo "✅ Configuration WhatsApp chargée<br>";
echo "📱 Numéro de test : " . TEST_RECIPIENT_NUMBER . "<br>";
?>
