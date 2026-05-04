<?php
// Configuration Twilio pour Dieynaba GP Holding - Version finale
define('TWILIO_ACCOUNT_SID', 'AC8c478e995a892c467dce41d33f10c648');
define('TWILIO_AUTH_TOKEN', 'bf30e342cfa63a38993a4bd8e15eff21');
define('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886');

// Numéro de test (vos notifications arrivent ici)
define('TWILIO_TEST_NUMBER', 'whatsapp:+221776542803');

function sendWhatsAppTwilio($to, $message) {
    if (strpos($to, 'whatsapp:') !== 0) {
        $to = 'whatsapp:' . ltrim($to, '+');
    }
    
    $url = 'https://api.twilio.com/2010-04-01/Accounts/' . TWILIO_ACCOUNT_SID . '/Messages.json';
    
    $postData = [
        'To' => $to,
        'From' => TWILIO_WHATSAPP_FROM,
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
    curl_close($ch);
    
    return [
        'success' => $http_code === 201,
        'http_code' => $http_code,
        'response' => json_decode($response, true)
    ];
}

function sendColisNotification($numero_suivi, $statut, $localisation = '') {
    $lien_suivi = "http://127.0.0.1:8000/suivi.php?numero=" . urlencode($numero_suivi);
    
    $emoji = [
        'enregistre' => '📝', 'depart' => '✈️', 'transit' => '🚚', 'arrivee' => '🛬', 'livre' => '✅'
    ];
    $icone = $emoji[$statut] ?? '📦';
    
    $message = "╔══════════════════════════════════════╗\n";
    $message .= "║     🌍 DIEYNABA GP HOLDING 🌍       ║\n";
    $message .= "╚══════════════════════════════════════╝\n\n";
    $message .= "{$icone} *MISE À JOUR COLIS*\n";
    $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $message .= "📊 Statut : *" . strtoupper($statut) . "*\n";
    if ($localisation) $message .= "📍 Localisation : {$localisation}\n";
    $message .= "🔗 Suivi : {$lien_suivi}\n\n";
    $message .= "📞 Service client : +33 7 58 68 63 48\n";
    $message .= "💬 WhatsApp : +221 77 654 28 03";
    
    return sendWhatsAppTwilio(TWILIO_TEST_NUMBER, $message);
}
?>
