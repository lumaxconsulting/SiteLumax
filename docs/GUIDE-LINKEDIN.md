# Guide d'utilisation — Templates LinkedIn Lumax Consulting

## 📦 Contenu du pack

### Bannières (à uploader tel quel)

| Fichier | Dimensions | Usage |
|---|---|---|
| `banner_profile.png` | 1584 × 396 px | Bannière de **votre profil LinkedIn personnel** |
| `banner_company.png` | 1128 × 191 px | Bannière de la **page entreprise Lumax Consulting** |

### Templates de posts (à personnaliser)

| Fichier HTML | Fichier PNG | Usage |
|---|---|---|
| `post_template_A.html` | `post_template_A.png` | Post "Question / Réflexion" — idéal pour lancer un débat |
| `post_template_B.html` | `post_template_B.png` | Post "Citation / Verbatim" — pour mettre en avant une idée forte |
| `post_template_C.html` | `post_template_C.png` | Post "Chiffre clé" — pour appuyer une statistique marquante |

---

## 🖼️ Installer les bannières

### Bannière profil LinkedIn

1. Allez sur votre profil : `https://www.linkedin.com/in/benoitmaillard/`
2. Cliquez sur le **crayon** au-dessus de votre photo de couverture
3. Uploadez `banner_profile.png`
4. Repositionnez si besoin (LinkedIn cache parfois une petite bande en bas à gauche derrière la photo de profil)
5. Enregistrer

### Bannière page entreprise

1. Allez sur la page Lumax Consulting : `https://www.linkedin.com/company/lumax-consulting/`
2. Cliquez sur **« Administrer la page »** puis le crayon sur la photo de couverture
3. Uploadez `banner_company.png`
4. Enregistrer

---

## ✏️ Personnaliser les templates de posts

Chaque template est un fichier HTML **entièrement éditable** avec un éditeur de texte (VSCode, Sublime, Notepad++, TextEdit...).

### Comment modifier un template

1. Ouvrez le fichier `.html` dans votre éditeur
2. Trouvez le texte à modifier (c'est toujours dans la balise `<div class="title">`, `<div class="quote">`, `<div class="number">` ou `<div class="caption">`)
3. Remplacez par votre texte
4. Sauvegardez

**Astuce** : le mot en italique cuivre dans chaque post est entouré de balises `<em>...</em>`. Exemple :
```html
<div class="title">Pourquoi votre <em>COMEX</em> ne doit pas déléguer l'IA ?</div>
```

Vous pouvez changer le mot mis en italique cuivre en déplaçant simplement les balises `<em>` et `</em>` autour du mot de votre choix.

### Exporter en image (PNG pour LinkedIn)

Deux méthodes selon vos outils :

**Méthode A — Via navigateur (recommandée)**

1. Ouvrez le fichier HTML dans Chrome ou Firefox
2. `Ctrl+P` (ou `Cmd+P`) → "Enregistrer au format PDF"
3. Puis convertir le PDF en PNG via un outil gratuit comme [ilovepdf.com/pdf_to_jpg](https://www.ilovepdf.com/pdf_to_jpg)

**Méthode B — Via capture d'écran**

1. Ouvrez le fichier HTML dans votre navigateur
2. Extensions type "GoFullPage" ou "FireShot" pour capturer toute la page
3. Crop au format carré 1080×1080

**Méthode C — Via un service en ligne**

Copiez le code HTML et collez-le dans [html2canvas.hertzen.com](https://html2canvas.hertzen.com) pour générer directement une image PNG.

---

## 📐 Formats LinkedIn à respecter

LinkedIn affiche les images selon des ratios spécifiques :

| Type de post | Ratio | Dimensions recommandées |
|---|---|---|
| **Post image carré** | 1:1 | **1080 × 1080 px** ⭐ (format de ces templates) |
| Post image horizontal | 1.91:1 | 1200 × 627 px |
| Post image vertical | 4:5 | 1080 × 1350 px |
| Article de blog LinkedIn | 1.91:1 | 1200 × 627 px |
| Carrousel / document PDF | 1:1 ou 4:5 | 1080 × 1080 ou 1080 × 1350 |

Les templates fournis sont au **format carré 1080×1080** qui est le plus engageant sur LinkedIn (prend plus de place dans le feed).

---

## 💡 Conseils de diffusion

### Rythme de publication

Pour une cible COMEX/CODIR :
- **1 à 2 posts par semaine** (mardi matin, jeudi matin sont les meilleurs créneaux BtoB)
- **Alterner les 3 formats** pour varier le feed : question → citation → chiffre

### Copy associé au post

L'image seule ne suffit pas. Écrivez un texte d'accompagnement structuré :

```
[Accroche forte, une ligne]

[Contexte en 2-3 lignes]

[Le point de vue / argument principal]

[Call to action discret ou question ouverte]

#hashtags pertinents (3-5 maximum)
```

Exemple pour le template A :

> L'IA est trop souvent traitée comme un « projet tech » confié à la DSI.
> 
> Erreur.
> 
> L'Intelligence Artificielle engage le modèle d'affaires, la culture, la responsabilité. C'est une décision qui appartient au COMEX — ou qui n'a pas lieu d'être.
> 
> Les équipes techniques exécutent. Le COMEX décide.
> 
> Et vous, comment ça se passe chez vous ?
> 
> #IA #Direction #StrategieIT

### Ce qui fonctionne bien sur LinkedIn

✅ Questions ouvertes en fin de post
✅ Posts courts (< 1200 caractères)
✅ Paragraphes d'une ligne (comme ci-dessus)
✅ Émojis discrets en début de ligne pour rythmer
✅ 3-5 hashtags pertinents (pas 20)
✅ Tagger des personnes **uniquement** si le post les concerne vraiment

### Ce qui plombe l'engagement

❌ Liens externes dans le post initial (LinkedIn pénalise — mettez les liens dans le 1er commentaire)
❌ Longs pavés sans respiration visuelle
❌ Hashtags à rallonge (> 10)
❌ Posts purement promotionnels ("achetez nos services !")
❌ Tag abusif de relations qui n'ont rien à voir avec le post

---

## 🔄 Créer votre propre bibliothèque

Au fil du temps, je recommande de :

1. **Dupliquer** les templates HTML en renommant (`post_A_ia_codir.html`, `post_A_cybersec.html`...) pour garder un historique
2. **Constituer un calendrier éditorial** (tableur Excel / Notion) avec les sujets prévus pour les 4 semaines à venir
3. **Mesurer** : après 10 posts, identifiez ceux qui ont le mieux performé (impressions, likes, commentaires) et reproduisez le format
4. **Faire circuler en interne** pour avis avant publication des messages importants

---

## 🛠️ Besoin d'un 4e template ?

Si vous voulez un template additionnel pour des usages spécifiques (événement, recrutement freelance, témoignage client...), dites-le moi — je peux le créer en gardant la cohérence graphique avec les 3 existants.
