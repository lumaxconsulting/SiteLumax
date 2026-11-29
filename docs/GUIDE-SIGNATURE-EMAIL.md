# Guide d'installation — Signature email Lumax Consulting

Ce guide explique comment installer votre signature HTML dans les principaux clients de messagerie.

## 📦 Fichiers fournis

- **`signature-email.html`** : la signature au format HTML (contient le logo en base64, pas besoin de fichier image séparé)
- **`signature_preview.png`** : aperçu visuel de ce que verront vos destinataires

---

## 🟢 Gmail (navigateur web) — LA MÉTHODE RECOMMANDÉE

Gmail ne permet pas de coller du code HTML directement dans ses paramètres. La meilleure méthode consiste à **ouvrir le fichier HTML dans votre navigateur, le copier visuellement, puis le coller dans Gmail**.

### Étapes :

1. **Ouvrez le fichier** `signature-email.html` dans votre navigateur (double-clic sur le fichier)
2. **Sélectionnez** toute la signature avec votre souris (du logo jusqu'à la fin de la mention de confidentialité) — `Ctrl+A` dans la zone de la signature
3. **Copiez** (`Ctrl+C` ou `Cmd+C`)
4. Allez dans **Gmail → Paramètres (roue dentée) → Voir tous les paramètres → Général → Signature**
5. Cliquez sur **« Créer »**, nommez votre signature (ex: "Lumax pro")
6. **Collez** (`Ctrl+V` ou `Cmd+V`) dans le champ de saisie
7. En bas de la page, **associez cette signature** à vos nouveaux emails ET aux réponses/transferts
8. Cliquez sur **« Enregistrer les modifications »**

✅ Le logo sera intégré automatiquement (il est encodé en base64 dans le HTML, pas besoin de l'uploader).

---

## 🔵 Outlook (version web — Microsoft 365)

1. Ouvrez **Outlook.com** ou Outlook 365 dans votre navigateur
2. Cliquez sur la **roue dentée** (paramètres) en haut à droite
3. **Courrier → Rédiger et répondre → Signature électronique**
4. Dans le champ de saisie, **ouvrez `signature-email.html`** dans un autre onglet de votre navigateur, sélectionnez toute la signature, copiez-la
5. **Collez** dans le champ signature Outlook
6. Activez **« Inclure automatiquement ma signature dans les nouveaux messages »**
7. **Enregistrer**

---

## 🔵 Outlook Desktop (Windows)

Outlook Desktop nécessite une méthode légèrement différente car il gère son propre format de signature.

### Méthode recommandée (copier-coller) :

1. Ouvrez **`signature-email.html`** dans votre navigateur
2. **Sélectionnez** toute la signature et **copiez** (`Ctrl+C`)
3. Dans Outlook : **Fichier → Options → Courrier → Signatures**
4. Créez une **Nouvelle signature**, nommez-la "Lumax"
5. **Cliquez dans la grande zone d'édition** et **collez** (`Ctrl+V`)
6. **Associez** cette signature aux "Nouveaux messages" et aux "Réponses/transferts"
7. **OK**

### Méthode avancée (pour intégrer directement le fichier) :

1. Ouvrez le dossier : `%APPDATA%\Microsoft\Signatures`
2. Copiez-y le fichier `signature-email.html` en le renommant en `Lumax.htm`
3. Dans Outlook, la signature **"Lumax"** apparaîtra automatiquement dans la liste

---

## 🍎 Apple Mail (macOS)

1. Ouvrez **Apple Mail → Mail (menu) → Réglages → Signatures**
2. Sélectionnez votre compte mail dans la colonne de gauche
3. Cliquez sur **« + »** pour créer une nouvelle signature
4. **Décochez** « Faire correspondre la police... par défaut » (sinon tout le formatage disparaît)
5. Ouvrez `signature-email.html` dans Safari
6. **Sélectionnez** et **copiez** la signature
7. **Collez** dans la fenêtre de signature Apple Mail
8. Fermez les réglages
9. Pour activer la signature : **Composer un nouveau mail → menu Signature → Lumax**

---

## 📱 Gmail Mobile (iOS / Android)

L'application Gmail mobile **ne supporte pas les signatures HTML**. Elle affiche uniquement du texte brut.

**Recommandation** : laissez la signature HTML uniquement côté desktop. Si vous voulez quelque chose côté mobile, configurez une version texte simple dans les paramètres de l'app Gmail :

```
Benoit Maillard
Directeur & Gérant
Lumax Consulting

benoit.maillard@lumax-consulting.fr
+33 (0)6 64 74 40 59
lumax-consulting.fr
```

---

## ⚠️ Points d'attention

### Le logo

Le logo est **encodé en base64** directement dans le HTML. Avantages :
- Aucun fichier image externe à uploader
- Le logo s'affiche même si le destinataire bloque les images externes

Inconvénient : augmente la taille de la signature (~15 Ko). C'est acceptable pour une signature professionnelle.

### Compatibilité

La signature a été testée sur les rendus **Gmail web, Outlook web, Outlook Desktop, Apple Mail**. Les clients mail les plus anciens (Outlook 2013 et antérieurs) peuvent afficher certains éléments différemment (bordures arrondies notamment).

### Si le logo ne s'affiche pas

Certains clients mail (Outlook Desktop notamment) peuvent bloquer les images en base64 par défaut. Dans ce cas :

1. Hébergez le logo quelque part (sur votre site : `https://lumax-consulting.fr/android-chrome-192x192.png`)
2. Remplacez dans le HTML la partie `src="data:image/png;base64,..."` (très longue) par `src="https://lumax-consulting.fr/android-chrome-192x192.png"`
3. Réimportez la signature

### Test envoi

Avant de diffuser, **envoyez-vous un email de test à une adresse externe** (Gmail, Yahoo, un client...) pour vérifier que le rendu est bon en réception.

---

## 🎨 Contenu de la signature

La signature intègre :

- **Logo carré** (80px, arrondi, fond bleu nuit) à gauche
- **Nom** en Georgia gras + **fonction** en italique cuivre
- **Ligne cuivre signature** (motif répété de la charte web)
- **Nom de société** en capitales cuivre espacées + **baseline**
- **3 contacts cliquables** avec puces cuivre : email, téléphone, site web
- **3 boutons d'action** : LinkedIn personnel (noir), Page entreprise (outline cuivre), Site web (plein cuivre)
- **Mention de confidentialité RGPD** en petit caractères gris

---

## 🛠️ Modifier la signature

Le fichier HTML est **entièrement éditable** avec un éditeur de texte (VSCode, Sublime, Notepad++…). Pour changer :

- Votre **fonction** : recherchez "Directeur · Gérant" et remplacez
- Votre **téléphone** : recherchez "+33 (0)6 64 74 40 59"
- Votre **email** : recherchez "benoit.maillard@lumax-consulting.fr"

Après modification, il suffit de recopier la signature dans votre client mail.
