# 🚀 Guide de déploiement automatique GitHub → OVH

Ce guide vous permet de configurer le **déploiement automatique** de votre site vers OVH à chaque `git push`.

**Résultat final** : vous poussez votre code sur GitHub, le site est à jour sur `lumax-consulting.fr` en moins d'une minute, sans toucher au FTP.

---

## 📐 Vue d'ensemble

```
┌─────────────────┐     git push     ┌─────────────────┐
│                 │ ───────────────> │                 │
│   Votre poste   │                  │     GitHub      │
│   (Claude)      │                  │   (repo privé)  │
│                 │                  │                 │
└─────────────────┘                  └────────┬────────┘
                                              │
                                              │ GitHub Actions
                                              │ se déclenche
                                              ↓
                                     ┌─────────────────┐
                                     │                 │
                                     │   OVH FTPS      │
                                     │   (lumax.fr)    │
                                     │                 │
                                     └─────────────────┘
```

---

## 🔐 Étape 1 — Récupérer vos identifiants FTP OVH

Vous aurez besoin de **3 informations** :

| Secret GitHub | Valeur OVH |
|---|---|
| `FTP_SERVER` | Adresse du serveur FTP (ex: `ftp.cluster0XX.hosting.ovh.net`) |
| `FTP_USERNAME` | Login FTP (ex: `lumaxxxxx` ou `lumaxxxxx-ftpuser1`) |
| `FTP_PASSWORD` | Mot de passe FTP |

### Où les trouver ?

1. Connectez-vous à l'**Espace Client OVH** : https://www.ovh.com/manager/
2. Allez dans **Web Cloud → Hébergements → `lumax-consulting.fr`** (ou le nom de votre offre)
3. Onglet **FTP - SSH**
4. Vous y verrez la liste de vos **comptes FTP** avec :
   - **Serveur** : `ftp.cluster0XX.hosting.ovh.net` (le XX varie selon votre cluster)
   - **Login** : affiché dans la colonne "Compte FTP"

### 🔑 Pour le mot de passe

Si vous ne l'avez plus en tête :

1. Cliquez sur les **« ... »** à droite du compte FTP
2. **Modifier le mot de passe** → définissez-en un nouveau, long et aléatoire (≥ 20 caractères)
3. OVH vous affiche le nouveau mot de passe, **copiez-le immédiatement**

💡 **Bonne pratique** : créez un **compte FTP dédié au déploiement** plutôt que d'utiliser le compte principal :
- Onglet **FTP - SSH → Ajouter un utilisateur**
- Nom : `deploy-github` par exemple
- Mot de passe : fort et aléatoire
- Répertoire autorisé : `/www/` (uniquement la racine web)

Comme ça, si un jour le token GitHub fuit, il est révocable sans impacter votre accès FTP principal.

---

## 🔒 Étape 2 — Ajouter les secrets dans GitHub

1. Allez sur votre repo : https://github.com/lumaxconsulting/SiteLumax
2. **Settings** (onglet en haut à droite)
3. Dans le menu de gauche : **Secrets and variables → Actions**
4. Cliquez sur **New repository secret**

Créez les **3 secrets** suivants :

| Name | Secret (valeur) |
|---|---|
| `FTP_SERVER` | `ftp.cluster0XX.hosting.ovh.net` |
| `FTP_USERNAME` | votre login FTP |
| `FTP_PASSWORD` | votre mot de passe FTP |

⚠️ **Attention** :
- Les noms sont **sensibles à la casse** (majuscules exactement comme ci-dessus)
- **Pas d'espaces** avant/après la valeur
- Une fois sauvegardés, les secrets ne sont **plus jamais affichés** (seulement modifiables ou supprimables)

---

## 🎯 Étape 3 — Vérifier le chemin de destination OVH

Le workflow pousse les fichiers dans `/www/` sur OVH. C'est le dossier standard pour les hébergements mutualisés OVH.

**Si votre configuration est différente** (sous-dossier, hébergement multisite...) :

1. Éditez le fichier `.github/workflows/deploy.yml`
2. Trouvez la ligne `server-dir: /www/`
3. Remplacez par le bon chemin, par exemple `./` si vous êtes déjà à la racine FTP

**Comment savoir ?** Ouvrez votre client FTP actuel (FileZilla, etc.), connectez-vous à OVH, et regardez dans quel dossier se trouvent vos fichiers HTML actuellement. C'est ce chemin-là.

---

## ▶️ Étape 4 — Premier déploiement

Deux façons de déclencher le workflow :

### A. Automatiquement, à chaque push

```bash
cd site-lumax
# faites vos modifications
git add .
git commit -m "Mise à jour contenu"
git push
```

Dès que le push arrive sur GitHub, le workflow démarre.

### B. Manuellement depuis GitHub

1. Repo GitHub → onglet **Actions**
2. Dans la colonne de gauche : **Déployer sur OVH**
3. Bouton **Run workflow** → **Run workflow** (confirmer)

Pratique pour tester sans faire de commit, ou pour redéployer sans modification.

---

## 📊 Étape 5 — Suivre l'exécution

1. Onglet **Actions** du repo
2. Vous voyez la liste des exécutions (une par push)
3. Cliquez sur une exécution pour voir les logs en détail
4. ✓ Pastille verte = succès · ✗ Pastille rouge = échec

En cas d'échec, les logs vous disent précisément quelle étape a planté (identifiants, chemin, etc.).

---

## 🧰 Options avancées

### Mode "dry-run" pour tester sans rien envoyer

Dans `deploy.yml`, changez :
```yaml
dry-run: false
```
en :
```yaml
dry-run: true
```

Le workflow listera ce qu'il **aurait** uploadé sans rien modifier sur OVH. Utile pour valider une grosse modification.

### Déploiement sur une autre branche (recette avant prod)

Si vous voulez tester sur un sous-domaine avant la prod, créez une branche `recette` et dupliquez le workflow :

- `.github/workflows/deploy-prod.yml` → push sur `main` → `/www/`
- `.github/workflows/deploy-recette.yml` → push sur `recette` → `/www/recette/`

### Fichiers de configuration locale (jamais déployés)

Si vous avez un `.user.ini` ou `.htaccess` qui diffère entre dev et prod, ajoutez-les à la section `exclude:` du workflow. Ils resteront intacts sur OVH.

---

## ❓ Dépannage

### « Login authentication failed »
→ Vérifiez `FTP_USERNAME` et `FTP_PASSWORD` dans les Secrets GitHub. Le mot de passe a peut-être expiré ou été changé.

### « EHOSTUNREACH » ou « ECONNREFUSED »
→ L'adresse `FTP_SERVER` est incorrecte. Revérifiez dans l'espace client OVH (le cluster peut changer).

### « 550 Create directory operation failed »
→ Le chemin `server-dir` dans `deploy.yml` n'existe pas ou n'est pas accessible. Testez avec `./` d'abord.

### « Fichiers manquants après déploiement »
→ Vérifiez la section `exclude:` du workflow. Un pattern trop large peut exclure vos fichiers.

### Les PHP ne s'exécutent pas, ils se téléchargent
→ Rien à voir avec le déploiement. Vérifier côté OVH que PHP est bien activé sur le domaine (par défaut oui).

---

## 🔐 Sécurité

- Les secrets GitHub sont **chiffrés** côté GitHub, inaccessibles même en lecture après création
- Le workflow utilise **FTPS** (FTP sur TLS), les identifiants ne circulent pas en clair
- Le compte FTP dédié `deploy-github` limite la casse en cas de fuite
- Jamais de secrets dans le code, toujours en variables d'environnement

---

## ✅ Récapitulatif

Une fois tout en place, votre cycle de modification du site devient :

```
1. Je vous livre des fichiers modifiés
2. Vous les copiez dans site-lumax/
3. ./deploy.sh  (ou git add . && git commit && git push)
4. ☕ 30 secondes plus tard, le site est à jour
```

Vous n'ouvrez plus jamais FileZilla.
