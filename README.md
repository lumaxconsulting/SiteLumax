# Site Lumax Consulting

Code source du site [lumax-consulting.fr](https://lumax-consulting.fr) : conseil en infrastructures IT, cloud et transformation (EURL, Fontenay-sous-Bois).

## Structure

```
.
├── public/                  Le site en ligne (seul dossier déployé chez OVH)
│   ├── index.html           Accueil, mentions légales et politique de confidentialité
│   ├── freelances.html      Vivier freelance et formulaire de candidature
│   ├── references.html      Cas clients anonymisés et témoignages
│   ├── send.php             Traitement du formulaire de contact
│   ├── candidature.php      Traitement des candidatures (upload de CV)
│   ├── sitemap.xml, robots.txt, site.webmanifest
│   └── favicon.*, apple-touch-icon.png, android-chrome-*.png
├── design/                  Travail de conception, jamais déployé
│   ├── maquettes-v2/        Trois pistes de refonte (A Cabinet, B Cockpit, C Statement)
│   ├── linkedin/            Bannières et modèles de posts
│   ├── signature-email/     Signature e-mail HTML
│   └── marque/              Logo source et modèle PowerPoint
├── docs/                    Guides (déploiement, formulaires, signature, LinkedIn, audit RGAA)
└── .github/workflows/       Déploiement automatique vers OVH
```

## Pile technique

- HTML, CSS et JavaScript sans framework ni étape de build
- PHP 7.4+ pour les formulaires (fonction `mail()`, extension `fileinfo`)
- Polices Google Fonts : Fraunces, Manrope, JetBrains Mono
- Hébergement mutualisé OVH

## Travailler sur le site

- `main` correspond à la production : un push qui touche `public/` déclenche le déploiement.
- Les nouvelles versions se préparent sur une branche (par exemple `v2`), puis passent par une pull request avant fusion dans `main`.
- Pour prévisualiser en local :

```bash
php -S localhost:8000 -t public
```

## Déploiement

Le workflow [deploy.yml](.github/workflows/deploy.yml) synchronise `public/` vers `/www/` en FTPS. Il attend trois secrets dans *Settings → Secrets and variables → Actions* : `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`. Sans eux, il s'arrête sans rien envoyer. La procédure complète est dans [docs/GUIDE-GITHUB-ACTIONS-OVH.md](docs/GUIDE-GITHUB-ACTIONS-OVH.md).

Avant une mise en ligne, vérifier dans `send.php` et `candidature.php` les variables `$destinataire`, `$expediteur` et `$domaines_autorises`.

## Contact

[contact@lumax-consulting.fr](mailto:contact@lumax-consulting.fr)
