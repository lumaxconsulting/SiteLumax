# Consignes pour Claude — Site Lumax Consulting

- Dépôt : https://github.com/lumaxconsulting/SiteLumax (public). Ne jamais y mettre de données personnelles non publiées, de secrets, de CV ni le contenu de `claude-chat/` (archive locale ignorée par git).
- `public/` est le site en production. Tout push sur `main` qui touche `public/` est déployé chez OVH dès que les secrets FTP existent.
- Travailler les nouvelles versions sur une branche dédiée (`v2`, `feat/...`) et ouvrir une pull request. Ne pas pousser directement sur `main` sans accord explicite.
- Site statique sans build. Styles communs dans `public/assets/css/site.css`, scripts communs dans `public/assets/js/site.js` ; pas de CSS inline par page. L'en-tête, la navigation et le pied de page sont dupliqués dans chaque page : les modifier partout. Liens internes en chemins absolus (`/`, `/freelances.html`).
- Formulaires : `<form data-endpoint="send.php">` ou `candidature.php`, noms de champs attendus par les scripts PHP inchangés.
- Mettre à jour `public/sitemap.xml` quand une page est ajoutée ou retirée.
- Prévisualisation : `php -S localhost:8000 -t public` (ou configuration « site » de `.claude/launch.json`, serveur Python sans PHP).
- Refonte v2 : direction B « Cockpit » retenue (maquette `design/maquettes-v2/v2-B-cockpit.html`), déclinée sur la branche `v2`. Ne pas réutiliser les chiffres inventés de la maquette (missions actives, taille du vivier) : s'en tenir aux chiffres déjà publiés.
- Menu : la rubrique en cours est marquée par `aria-current` ("page" sur les pages, "location" sur l'accueil selon la section visible, géré dans `site.js`).
- Cache : le `.htaccess` garde CSS et JS 7 jours. À chaque modification de `site.css` ou `site.js`, incrémenter le paramètre `?v=` dans toutes les pages.
- Articles (`public/insights/<slug>.html`) : repris des posts LinkedIn de Lumax Consulting. Garder le texte du post, n'ajouter que titre, chapô, intertitres et encadré « L'essentiel » fidèles au post. Pour un nouvel article : copier un article existant, mettre à jour ses données structurées (Article + fil d'Ariane), puis ajouter la carte dans `insights/index.html`, la section Insights de l'accueil, `sitemap.xml` et `llms.txt`.
- SEO/GEO : chaque page porte un bloc JSON-LD `@graph` (organisation, Benoit Maillard, site, plus le type propre à la page) et l'image de partage `/assets/img/og-lumax.png`.
- `public/googleb01d8e7fcd13bc5a.html` : fichier de validation Google Search Console. Ne jamais le supprimer ni le modifier.
- Balise `msvalidate.01` dans `public/index.html` : validation Bing Webmaster Tools. Ne jamais la supprimer.
- Aucune ressource externe : polices hébergées dans `public/assets/fonts/` (Space Grotesk, JetBrains Mono, WOFF2 latin + latin-ext, licence OFL) et déclarées en `@font-face` en tête de `site.css`. Ne pas réintroduire Google Fonts ni d'autre CDN.
- Messagerie : `public/.well-known/mta-sts.txt` est la politique MTA-STS du domaine, servie sur `mta-sts.lumax-consulting.fr` par GitHub Pages depuis le dossier `mta-sts/` (workflow `mta-sts-pages.yml`, l'hébergement OVH ne pouvant pas accueillir de domaine supplémentaire) ; garder `mta-sts/.well-known/mta-sts.txt` identique. Ne pas la supprimer ; si elle change, mettre à jour l'`id` de l'enregistrement DNS `_mta-sts`. Les formulaires PHP passent `-f` + l'expéditeur à `mail()` pour que l'enveloppe soit alignée (DMARC en `p=quarantine`) : ne pas retirer ce paramètre.
