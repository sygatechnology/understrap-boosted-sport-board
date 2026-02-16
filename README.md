# Understrap Child - Association Sportive

## Description
Thème enfant d'Understrap personnalisé pour une association sportive d'entreprise, utilisant Orange Boosted avec le plugin Syga Sport Board.

## Prérequis
- WordPress 5.9+
- Thème parent : Understrap
- Plugin : Syga Sport Board

## Installation

### 1. Installer le thème parent Understrap
1. Télécharger Understrap depuis WordPress.org
2. Installer via Apparence → Thèmes → Ajouter
3. Ne PAS activer (on activera le child)

### 2. Installer ce thème enfant
1. Télécharger le dossier `understrap-child-sygasb`
2. Uploader dans `/wp-content/themes/`
3. Activer via Apparence → Thèmes

### 3. Installer le plugin
1. Uploader `syga-sport-board.zip`
2. Activer le plugin
3. Configurer l'association dans le menu admin

### 4. Créer les pages
Suivre le guide dans `CONTENU-PAGES-WORDPRESS.md` pour créer toutes les pages avec les shortcodes.

### 5. Configurer les menus
1. Aller dans Apparence → Menus
2. Créer "Menu Principal" avec les pages
3. Assigner à "Primary Menu"

### 6. Personnaliser (Optionnel)
1. Aller dans Apparence → Personnaliser
2. Configurer:
   - Logo
   - Informations de contact
   - Réseaux sociaux
   - Couleurs (déjà configurées pour Orange)

## Fonctionnalités

### Shortcodes disponibles
- `[sygasb_disciplines_grid]` - Grille des disciplines
- `[sygasb_upcoming_events]` - Prochains événements
- `[sygasb_stats]` - Statistiques association
- `[sygasb_registration_form]` - Formulaire inscription
- `[sygasb_contact_form]` - Formulaire de contact
- Et 10 autres shortcodes...

Voir le guide complet : `GUIDE-SHORTCODES-FRONTEND.md`

### Orange Boosted
Le thème utilise Orange Boosted (Bootstrap 5 personnalisé Orange) avec :
- Couleurs Orange (#ff7900)
- Fonts HelvNeue
- Composants accessibles (RGAA)

### Zones de widgets
- Footer 1, 2, 3, 4
- Sidebar Événements

### Pages templates
- Template disciplines
- Template événements
- Template espace membre

## Structure des fichiers

```
understrap-child-sygasb/
├── style.css              # Styles Orange Boosted
├── functions.php          # Fonctions et enqueue
├── footer.php             # Footer 4 colonnes
├── js/
│   └── child-theme.js     # Scripts personnalisés
└── page-templates/        # Templates de pages
```

## Personnalisation

### Couleurs Orange
Variables CSS dans `style.css` :
```css
--orange: #ff7900;
--dark-orange: #cd6600;
--black: #000;
```

### Remplacer Bootstrap par Boosted
Déjà configuré dans `functions.php` :
- Désactivation Bootstrap Understrap
- Activation Orange Boosted CSS/JS
- Fonts Orange

## Support
- Documentation : voir fichiers `.md` inclus
- Plugin : Syga Sport Board v6.1+
- Thème parent : Understrap 1.2+

## Auteur
Développé pour Association Sportive

## Licence
GPL v2 or later

## Changelog

### Version 1.0.0
- Version initiale
- Intégration Orange Boosted
- 15 shortcodes frontend
- Footer 4 colonnes personnalisé
- Templates de pages
