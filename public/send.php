<?php
/**
 * ═══════════════════════════════════════════════════════════════
 *  Lumax Consulting — Traitement du formulaire de contact
 * ═══════════════════════════════════════════════════════════════
 *
 *  À CONFIGURER AVANT MISE EN PRODUCTION :
 *   → $destinataire       : votre vraie adresse de réception
 *   → $expediteur         : email "From" (DOIT être un email de VOTRE domaine)
 *   → $domaines_autorises : liste des URLs d'où le formulaire peut être soumis
 *                           (production + éventuellement preprod + localhost)
 *
 *  Déploiement :
 *   → Placer ce fichier à la racine du site, à côté de index.html
 *   → L'hébergeur doit supporter PHP 7.4+ (c'est le cas d'OVH,
 *     o2switch, Hostinger, Infomaniak, 1&1 IONOS, PlanetHoster…)
 *   → Aucune dépendance externe : 100% PHP natif
 * ═══════════════════════════════════════════════════════════════
 */

// ─────────── CONFIGURATION ───────────
$destinataire   = 'contact@lumax-consulting.fr';           // ← Votre email de réception
$expediteur     = 'no-reply@lumax-consulting.fr';          // ← Email "From" (de votre domaine, pour éviter le spam)

// Domaines autorisés à soumettre le formulaire (protection CSRF)
// Ajoutez ici votre URL de production + éventuellement preprod / localhost pour les tests
$domaines_autorises = [
    'https://www.lumax-consulting.fr',
    'https://lumax-consulting.fr',
    // 'http://localhost',
    // 'http://localhost:8000',
    // 'https://lumax.monsite.ovh',  // ex. URL de preprod OVH
];

$sujet_prefix   = '[Lumax Consulting] Nouveau message — ';

// ─────────── HEADERS DE SÉCURITÉ ───────────
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// CORS : autorise uniquement les domaines listés
$origine_requete = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origine_requete, $domaines_autorises, true)) {
    header('Access-Control-Allow-Origin: ' . $origine_requete);
}
header('Access-Control-Allow-Methods: POST');

// ─────────── VÉRIFICATIONS DE BASE ───────────

// Uniquement POST accepté
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// Protection CSRF : vérifier que la requête vient bien d'un domaine autorisé
$origine = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';
$origine_valide = false;

if ($origine) {
    foreach ($domaines_autorises as $domaine) {
        // On compare les hosts pour accepter avec ou sans slash final, avec sous-chemin, etc.
        $host_autorise = parse_url($domaine, PHP_URL_HOST);
        $host_origine  = parse_url($origine, PHP_URL_HOST);
        if ($host_autorise && $host_origine && $host_autorise === $host_origine) {
            $origine_valide = true;
            break;
        }
    }
}

if (!$origine_valide) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Origine non autorisée.']);
    exit;
}

// ─────────── ANTI-SPAM : HONEYPOT ───────────
// Le champ "website" est caché côté HTML. Seuls les bots le remplissent.
if (!empty($_POST['website'])) {
    // On renvoie un succès factice pour ne pas donner d'indice au bot
    echo json_encode(['success' => true, 'message' => 'Message envoyé.']);
    exit;
}

// ─────────── RÉCUPÉRATION & NETTOYAGE ───────────
function clean($value) {
    // Mail en texte brut : pas d'échappement HTML (sinon « d&#039;un »). Les balises sont retirées
    // et les retours à la ligne dans les champs d'en-tête restent bloqués plus bas.
    return trim(strip_tags($value ?? ''));
}

$firstname = clean($_POST['firstname'] ?? '');
$lastname  = clean($_POST['lastname']  ?? '');
$email     = clean($_POST['email']     ?? '');
$company   = clean($_POST['company']   ?? '');
$phone     = clean($_POST['phone']     ?? '');
$subject   = clean($_POST['subject']   ?? '');
$message   = clean($_POST['message']   ?? '');
$rgpd      = !empty($_POST['rgpd']);

// ─────────── VALIDATION ───────────
$errors = [];

if (strlen($firstname) < 2)  $errors[] = 'Prénom invalide';
if (strlen($lastname)  < 2)  $errors[] = 'Nom invalide';
if (strlen($message)   < 10) $errors[] = 'Message trop court';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide';
if (!$rgpd) $errors[] = 'Consentement RGPD requis';

// Anti-injection basique dans les en-têtes
foreach ([$firstname, $lastname, $email, $company, $phone, $subject] as $champ) {
    if (preg_match('/[\r\n]|Content-Type:|Bcc:|Cc:/i', $champ)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Requête invalide.']);
        exit;
    }
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => implode(' · ', $errors)]);
    exit;
}

// ─────────── RATE LIMITING (basique, par IP) ───────────
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rate_file = sys_get_temp_dir() . '/lumax_rate_' . md5($ip);
if (file_exists($rate_file) && (time() - filemtime($rate_file)) < 60) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Veuillez patienter avant de renvoyer un message.']);
    exit;
}
touch($rate_file);

// ─────────── CONSTRUCTION DE L'EMAIL ───────────
$sujet_mail = $sujet_prefix . ($subject ?: 'Demande de contact');

$corps  = "Nouveau message depuis le site Lumax Consulting\n";
$corps .= str_repeat('═', 55) . "\n\n";
$corps .= "Prénom    : {$firstname}\n";
$corps .= "Nom       : {$lastname}\n";
$corps .= "Email     : {$email}\n";
if ($company) $corps .= "Entreprise: {$company}\n";
if ($phone)   $corps .= "Téléphone : {$phone}\n";
if ($subject) $corps .= "Sujet     : {$subject}\n";
$corps .= "\n" . str_repeat('─', 55) . "\n";
$corps .= "MESSAGE :\n";
$corps .= str_repeat('─', 55) . "\n\n";
$corps .= $message . "\n\n";
$corps .= str_repeat('═', 55) . "\n";
$corps .= "Reçu le " . date('d/m/Y à H:i') . " depuis {$ip}\n";

$headers  = "From: Lumax Consulting <{$expediteur}>\r\n";
$nom_entete = str_replace(['"', '<', '>', ',', ';'], '', "{$firstname} {$lastname}");
$headers .= "Reply-To: \"{$nom_entete}\" <{$email}>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "Content-Transfer-Encoding: 8bit\r\n";

// ─────────── ENVOI ───────────
// Enveloppe (Return-Path) alignée sur le domaine : SPF include:mx.ovh.com valide l'envoi et DMARC passe.
$envoye = mail($destinataire, '=?UTF-8?B?' . base64_encode($sujet_mail) . '?=', $corps, $headers, '-f' . $expediteur);

if ($envoye) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Message envoyé avec succès. Nous vous répondons sous 48 heures.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "Erreur d'envoi. Merci de nous contacter directement par email."
    ]);
}
