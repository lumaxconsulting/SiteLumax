# Consignes pour Claude — Site Lumax Consulting

- Dépôt : https://github.com/lumaxconsulting/SiteLumax (public). Ne jamais y mettre de données personnelles non publiées, de secrets, de CV ni le contenu de `claude-chat/` (archive locale ignorée par git).
- `public/` est le site en production. Tout push sur `main` qui touche `public/` est déployé chez OVH dès que les secrets FTP existent.
- Travailler les nouvelles versions sur une branche dédiée (`v2`, `feat/...`) et ouvrir une pull request. Ne pas pousser directement sur `main` sans accord explicite.
- Site statique sans build : HTML/CSS/JS inline par page, PHP pour les formulaires. Liens internes en chemins absolus (`/`, `/freelances.html`).
- Mettre à jour `public/sitemap.xml` quand une page est ajoutée ou retirée.
- Prévisualisation : `php -S localhost:8000 -t public`.
- Refonte v2 en cours : trois pistes dans `design/maquettes-v2/`. La direction n'est pas encore choisie ; elle sera ensuite déclinée sur accueil, freelances et références.
