# Consignes pour Claude — Site Lumax Consulting

- Dépôt : https://github.com/lumaxconsulting/SiteLumax (public). Ne jamais y mettre de données personnelles non publiées, de secrets, de CV ni le contenu de `claude-chat/` (archive locale ignorée par git).
- `public/` est le site en production. Tout push sur `main` qui touche `public/` est déployé chez OVH dès que les secrets FTP existent.
- Travailler les nouvelles versions sur une branche dédiée (`v2`, `feat/...`) et ouvrir une pull request. Ne pas pousser directement sur `main` sans accord explicite.
- Site statique sans build. Styles communs dans `public/assets/css/site.css`, scripts communs dans `public/assets/js/site.js` ; pas de CSS inline par page. L'en-tête, la navigation et le pied de page sont dupliqués dans chaque page : les modifier partout. Liens internes en chemins absolus (`/`, `/freelances.html`).
- Formulaires : `<form data-endpoint="send.php">` ou `candidature.php`, noms de champs attendus par les scripts PHP inchangés.
- Mettre à jour `public/sitemap.xml` quand une page est ajoutée ou retirée.
- Prévisualisation : `php -S localhost:8000 -t public` (ou configuration « site » de `.claude/launch.json`, serveur Python sans PHP).
- Refonte v2 : direction B « Cockpit » retenue (maquette `design/maquettes-v2/v2-B-cockpit.html`), déclinée sur la branche `v2`. Ne pas réutiliser les chiffres inventés de la maquette (missions actives, taille du vivier) : s'en tenir aux chiffres déjà publiés.
- Cache : le `.htaccess` garde CSS et JS 7 jours. À chaque modification de `site.css` ou `site.js`, incrémenter le paramètre `?v=` dans toutes les pages.
