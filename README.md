# WP Stage — Rapport de stage interactif

![Aperçu du thème WP Stage](screenshot.png)

Thème WordPress sur mesure réalisé pendant un stage chez **[Etienne Leriche, web designer freelance](https://etienneleriche.com/)**, du 29 septembre au 18 octobre 2025.

L'idée : remplacer le traditionnel rapport de stage en PDF par un **petit site WordPress** que le stagiaire construit lui-même, de la maquette à l'intégration. Le rapport devient un projet concret, qu'on peut montrer en ligne.

Rapport réalisé par **[Lubin Froeliger](https://github.com/zergoxsix/)**, élève de terminale.

## Ce qu'on apprend avec ce projet

Le projet sert de fil rouge pendant tout le stage. Chaque notion vue est tout de suite appliquée sur un vrai site :

- **Structure d'un thème WordPress** : `header.php`, `footer.php`, `front-page.php`, `index.php`, et le rôle de `functions.php`.
- **Chargement propre des ressources** : styles et scripts déclarés avec `wp_enqueue_style` / `wp_enqueue_script` plutôt qu'en dur dans le HTML.
- **Bootstrap 5 personnalisé en SCSS** : variables de couleurs, espacements et composants surchargées *avant* l'import de Bootstrap, couleurs personnalisées générées en boucle, fichiers partiels par zone (`_header`, `_footer`, `_global`).
- **Intégration responsive** : grille Bootstrap, navigation mobile repliable, ordre des colonnes inversé selon l'écran.
- **Illustration SVG animée en CSS** : flottement, pulsations de couleur, rotations, sans JavaScript.
- **Les détails qui font pro** : balises meta, favicons clair/sombre, `theme-color`, Google Fonts (Nunito), Bootstrap Icons, liens externes sécurisés (`rel="noopener noreferrer"`).

## Stack

| Outil | Usage |
| --- | --- |
| WordPress | Thème classique en PHP |
| Bootstrap 5.3 | Grille, composants, utilitaires |
| SCSS (Sass) | Personnalisation de Bootstrap et styles du thème |
| Bootstrap Icons | Icônes (CDN) |
| Google Fonts | Police Nunito |

## Arborescence

```
wp-stage/
├── assets/
│   └── img/              # Logo et illustration SVG du hero
├── src/
│   └── scss/
│       ├── styles.scss   # Point d'entrée + animations
│       ├── _global.scss  # Import de Bootstrap + styles globaux
│       ├── _variables.scss
│       ├── _mixins.scss
│       ├── _header.scss
│       └── _footer.scss
├── functions.php         # Chargement des styles et scripts
├── header.php            # <head>, navigation
├── front-page.php        # Page d'accueil du rapport
├── footer.php
├── index.php
├── style.css             # En-tête du thème
└── screenshot.png        # Aperçu affiché dans l'admin WordPress
```

## Installation

1. Cloner le dépôt dans le dossier des thèmes d'un WordPress local :

   ```bash
   cd wp-content/themes
   git clone https://github.com/El-Cassegrain/wp-stage.git
   cd wp-stage
   ```

2. Installer les dépendances :

   ```bash
   npm install
   ```

3. Compiler le SCSS vers la feuille de style chargée par le thème :

   ```bash
   npx sass src/scss/styles.scss assets/css/style.css --watch
   ```

4. Dans l'admin WordPress, aller dans **Apparence → Thèmes** et activer **WP Stage**.

## Crédits

- Conception et intégration : Lubin Froeliger, stagiaire
- Encadrement : [Etienne Leriche](https://etienneleriche.com/), web designer freelance à Limoges

Projet pédagogique, partagé pour montrer ce qu'un stage peut produire quand on part d'un vrai projet.
