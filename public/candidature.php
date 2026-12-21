<?php
/**
 * ═══════════════════════════════════════════════════════════════
 *  Lumax Consulting — Traitement du formulaire de candidature freelance
 *  avec upload de CV en pièce jointe email
 * ═══════════════════════════════════════════════════════════════
 *
 *  À CONFIGURER AVANT MISE EN PRODUCTION :
 *   → $destinataire       : votre vraie adresse de réception candidatures
 *   → $expediteur         : email "From" (DOIT être un email de VOTRE domaine)
 *   → $domaines_autorises : liste des URLs d'où le formulaire peut être soumis
 *
 *  Déploiement :
 *   → Placer ce fichier à la racine du site, à côté de freelances.html
 *   → L'hébergeur doit supporter PHP 7.4+ (OVH compatible)
 *   → Aucune dépendance externe : 100% PHP natif
 * ═══════════════════════════════════════════════════════════════
 */

// ─────────── CONFIGURATION ───────────
$destinataire   = 'benoit.maillard@lumax-consulting.fr';
$expediteur     = 'no-reply@lumax-consulting.fr';

$domaines_autorises = [
    'https://www.lumax-consulting.fr',
    'https://lumax-consulting.fr',
    // 'http://localhost',
];

$sujet_prefix   = '[Lumax · Candidature Freelance] ';
$taille_max_cv  = 5 * 1024 * 1024; // 5 Mo
$types_cv_autorises = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];
$extensions_cv_autorisees = ['pdf', 'doc', 'docx'];

// ─────────── HEADERS DE SÉCURITÉ ───────────
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$origine_requete = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origine_requete, $domaines_autorises, true)) {
    header('Access-Control-Allow-Origin: ' . $origine_requete);
}
header('Access-Control-Allow-Methods: POST');

// ─────────── VÉRIFICATIONS DE BASE ───────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// Protection CSRF : origine autorisée
$origine = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';
$origine_valide = false;
if ($origine) {
    foreach ($domaines_autorises as $domaine) {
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
if (!empty($_POST['website'])) {
    echo json_encode(['success' => true, 'message' => 'Candidature envoyée.']);
    exit;
}

// ─────────── RÉCUPÉRATION & NETTOYAGE ───────────
function clean($value) {
    // Mail en texte brut : pas d'échappement HTML (sinon « d&#039;un »). Les balises sont retirées
    // et les retours à la ligne dans les champs d'en-tête restent bloqués plus bas.
    return trim(strip_tags($value ?? ''));
}

$firstname    = clean($_POST['firstname']    ?? '');
$lastname     = clean($_POST['lastname']     ?? '');
$email        = clean($_POST['email']        ?? '');
$phone        = clean($_POST['phone']        ?? '');
$linkedin     = clean($_POST['linkedin']     ?? '');
$location     = clean($_POST['location']     ?? '');
$profile      = clean($_POST['profile']      ?? '');
$experience   = clean($_POST['experience']   ?? '');
$tjm          = clean($_POST['tjm']          ?? '');
$availability = clean($_POST['availability'] ?? '');
$summary      = clean($_POST['summary']      ?? '');
$rgpd         = !empty($_POST['rgpd']);

// Compétences multiples
$tech_raw = $_POST['tech'] ?? [];
$tech_list = [];
if (is_array($tech_raw)) {
    foreach ($tech_raw as $t) {
        $tech_list[] = clean($t);
    }
}
$tech = implode(', ', $tech_list);

// ─────────── VALIDATION ───────────
$errors = [];
if (strlen($firstname) < 2)    $errors[] = 'Prénom invalide';
if (strlen($lastname)  < 2)    $errors[] = 'Nom invalide';
if (strlen($summary)   < 20)   $errors[] = 'Résumé de parcours trop court (20 caractères minimum)';
if (strlen($location)  < 2)    $errors[] = 'Localisation invalide';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide';
if (empty($phone))             $errors[] = 'Téléphone requis';
if (empty($profile))           $errors[] = 'Type de profil requis';
if (empty($experience))        $errors[] = 'Expérience requise';
if (empty($tjm))               $errors[] = 'TJM requis';
if (empty($availability))      $errors[] = 'Disponibilité requise';
if (!$rgpd)                    $errors[] = 'Consentement RGPD requis';

// Anti-injection headers
foreach ([$firstname, $lastname, $email, $phone, $linkedin, $location, $profile, $experience, $tjm, $availability] as $champ) {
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

// ─────────── VALIDATION DU CV UPLOADÉ ───────────
$cv_attachment = null;
$cv_filename = null;
$cv_content = null;
$cv_mime = null;

if (isset($_FILES['cv']) && $_FILES['cv']['error'] !== UPLOAD_ERR_NO_FILE) {
    $cv = $_FILES['cv'];

    // Erreurs d'upload
    if ($cv['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        $msg = match($cv['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Le fichier CV dépasse la taille maximale autorisée.',
            UPLOAD_ERR_PARTIAL => 'Upload du CV incomplet. Merci de réessayer.',
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'Erreur serveur lors de l\'upload.',
            default => 'Erreur lors de l\'upload du CV.',
        };
        echo json_encode(['success' => false, 'message' => $msg]);
        exit;
    }

    // Taille
    if ($cv['size'] > $taille_max_cv) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'CV trop lourd (5 Mo maximum).']);
        exit;
    }

    // Extension
    $ext = strtolower(pathinfo($cv['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $extensions_cv_autorisees, true)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Format CV non autorisé (PDF, DOC, DOCX uniquement).']);
        exit;
    }

    // Type MIME réel (plus sûr que $_FILES['cv']['type'] qui vient du client)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $real_mime = $finfo->file($cv['tmp_name']);
    if (!in_array($real_mime, $types_cv_autorises, true)) {
        // Parfois les .docx sont détectés comme zip, on tolère
        if (!($ext === 'docx' && in_array($real_mime, ['application/zip', 'application/octet-stream'], true))) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Fichier CV invalide.']);
            exit;
        }
    }

    // Lire le contenu pour l'attacher à l'email
    $cv_content = file_get_contents($cv['tmp_name']);
    $cv_mime = $real_mime;
    // Nettoyer le nom du fichier pour éviter les caractères dangereux
    $safe_name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $cv['name']);
    $cv_filename = 'CV_' . $firstname . '_' . $lastname . '_' . date('Y-m-d') . '.' . $ext;
    $cv_filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $cv_filename);
}

// ─────────── RATE LIMITING ───────────
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rate_file = sys_get_temp_dir() . '/lumax_cand_rate_' . md5($ip);
if (file_exists($rate_file) && (time() - filemtime($rate_file)) < 120) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Veuillez patienter avant de renvoyer une candidature.']);
    exit;
}
touch($rate_file);

// ─────────── CONSTRUCTION DE L'EMAIL AVEC PIÈCE JOINTE ───────────
$sujet_mail = $sujet_prefix . $firstname . ' ' . $lastname . ' — ' . $profile;

// Corps texte
$corps  = "Nouvelle candidature freelance — Lumax Consulting\n";
$corps .= str_repeat('═', 55) . "\n\n";
$corps .= "── IDENTITÉ ──\n";
$corps .= "Nom          : {$firstname} {$lastname}\n";
$corps .= "Email        : {$email}\n";
$corps .= "Téléphone    : {$phone}\n";
if ($linkedin) $corps .= "LinkedIn     : {$linkedin}\n";
$corps .= "Localisation : {$location}\n\n";

$corps .= "── PROFIL ──\n";
$corps .= "Type         : {$profile}\n";
$corps .= "Expérience   : {$experience}\n";
$corps .= "TJM          : {$tjm} € HT\n";
$corps .= "Disponibilité: {$availability}\n";
if ($tech) $corps .= "Compétences  : {$tech}\n";
$corps .= "\n";

$corps .= "── PARCOURS ──\n";
$corps .= $summary . "\n\n";

$corps .= str_repeat('═', 55) . "\n";
$corps .= "Reçu le " . date('d/m/Y à H:i') . " depuis {$ip}\n";
if ($cv_filename) {
    $corps .= "CV joint     : {$cv_filename}\n";
} else {
    $corps .= "CV           : non fourni\n";
}

// Construction email multipart (texte + pièce jointe éventuelle)
$boundary = 'lumax_boundary_' . md5(uniqid((string) mt_rand(), true));

$headers  = "From: Lumax Consulting <{$expediteur}>\r\n";
$nom_entete = str_replace(['"', '<', '>', ',', ';'], '', "{$firstname} {$lastname}");
$headers .= "Reply-To: \"{$nom_entete}\" <{$email}>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";

if ($cv_content) {
    // Email multipart avec pièce jointe
    $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

    $body  = "--{$boundary}\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
    $body .= $corps . "\r\n\r\n";

    $body .= "--{$boundary}\r\n";
    $body .= "Content-Type: {$cv_mime}; name=\"{$cv_filename}\"\r\n";
    $body .= "Content-Transfer-Encoding: base64\r\n";
    $body .= "Content-Disposition: attachment; filename=\"{$cv_filename}\"\r\n\r\n";
    $body .= chunk_split(base64_encode($cv_content)) . "\r\n";

    $body .= "--{$boundary}--";
} else {
    // Email simple sans pièce jointe
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: 8bit\r\n";
    $body = $corps;
}

// ─────────── ENVOI ───────────
// Enveloppe (Return-Path) alignée sur le domaine : SPF include:mx.ovh.com valide l'envoi et DMARC passe.
$envoye = mail($destinataire, '=?UTF-8?B?' . base64_encode($sujet_mail) . '?=', $body, $headers, '-f' . $expediteur);

if ($envoye) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Candidature envoyée avec succès. Nous revenons vers vous sous 7 jours ouvrés si votre profil correspond.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "Erreur d'envoi. Merci de nous contacter directement par email."
    ]);
}
