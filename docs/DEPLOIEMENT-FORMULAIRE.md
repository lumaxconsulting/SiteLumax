# Lumax Consulting — Guide de déploiement du formulaire

Ce dossier contient :
- `lumax-consulting.html` : le site complet
- `send.php` : le script d'envoi d'email
- Ce guide

## 📋 Prérequis côté hébergeur

Votre hébergement doit supporter **PHP 7.4 ou supérieur**. C'est le cas par défaut chez :

- ✅ OVH (tous les offres mutualisés)
- ✅ o2switch
- ✅ Hostinger
- ✅ Infomaniak
- ✅ 1&1 IONOS
- ✅ PlanetHoster
- ✅ LWS, Gandi, etc.

❌ **Ne fonctionne PAS sur** : GitHub Pages, Netlify, Vercel (ce sont des hébergeurs statiques sans PHP).

## 🚀 Étapes de déploiement

### 1. Configurer `send.php`

Ouvrez `send.php` et modifiez les 3 premières lignes de configuration (lignes 24-27) :

```php
$destinataire   = 'contact@lumax-consulting.fr';     // ← VOTRE email de réception
$expediteur     = 'no-reply@lumax-consulting.fr';    // ← email de VOTRE domaine
$domaine_site   = 'https://www.lumax-consulting.fr'; // ← votre nom de domaine exact
```

**IMPORTANT — email "From" :** l'email `$expediteur` **doit** appartenir à votre domaine (`@lumax-consulting.fr`). Si vous mettez `gmail.com` ici, vos emails finiront directement en spam.

### 2. Uploader les fichiers

Via FTP (FileZilla, Cyberduck) ou le gestionnaire de fichiers de votre hébergeur, placez les 2 fichiers à la **racine** de votre site (là où se trouve normalement `index.html`) :

```
/ (racine web)
├── index.html        ← renommez lumax-consulting.html en index.html
└── send.php
```

### 3. Tester

1. Accédez à votre site : `https://www.lumax-consulting.fr`
2. Allez dans la section Contact
3. Remplissez et envoyez un message de test
4. Vérifiez que l'email arrive bien sur `contact@lumax-consulting.fr`

### 4. Améliorer la délivrabilité (recommandé)

Pour éviter que vos emails finissent en spam, configurez ces 3 enregistrements DNS chez votre registrar (OVH, Gandi, etc.) :

- **SPF** : `v=spf1 include:_spf.votre-hebergeur.com ~all`
- **DKIM** : fourni par votre hébergeur email (interface de gestion)
- **DMARC** : `v=DMARC1; p=quarantine; rua=mailto:contact@lumax-consulting.fr`

La plupart des hébergeurs (OVH, Infomaniak…) configurent SPF et DKIM automatiquement si vous utilisez leur service email. Vérifiez leur documentation.

## 🛡️ Sécurité incluse

Le script intègre déjà :

- ✅ Validation stricte des champs
- ✅ Protection anti-injection d'en-têtes SMTP
- ✅ **Honeypot anti-spam** (champ caché `website`)
- ✅ **Rate limiting** : 1 envoi / IP / minute
- ✅ Protection CSRF basique (vérification de l'origine)
- ✅ Échappement HTML de toutes les données

## 🔧 Dépannage

**"Erreur d'envoi" s'affiche sur le site**
→ Vérifiez que `send.php` est bien à la racine, accessible à `https://www.lumax-consulting.fr/send.php`
→ Vérifiez les logs PHP de votre hébergeur

**Les emails partent mais n'arrivent pas (ou en spam)**
→ Configurez SPF/DKIM/DMARC (étape 4 ci-dessus)
→ Vérifiez que `$expediteur` est bien un email de votre domaine
→ Certains hébergeurs bloquent `mail()` : contactez leur support ou activez l'envoi PHP mail

**"Méthode non autorisée" au test**
→ Normal si vous accédez à `send.php` directement dans le navigateur (GET). Il n'accepte que les POST depuis le formulaire.

## 📧 Auto-réponse (optionnel)

Pour envoyer automatiquement un email de confirmation au visiteur, ajoutez juste avant la ligne `if ($envoye)` dans `send.php` :

```php
// Auto-réponse au visiteur
$auto_reply = "Bonjour {$firstname},\n\nNous avons bien reçu votre message et nous vous répondrons sous 48 heures.\n\nCordialement,\nL'équipe Lumax Consulting";
$auto_headers = "From: Lumax Consulting <{$expediteur}>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
mail($email, '=?UTF-8?B?' . base64_encode('Nous avons bien reçu votre message') . '?=', $auto_reply, $auto_headers);
```
