=== CaseConverta – Case Converter ===
Contributors: caseconverta
Tags: case converter, uppercase, lowercase, elementor, text tools
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.6.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Convertisseur de casse optimisé SEO : widget Elementor, shortcode, et masquage des outils page par page.

== Description ==

12 formats : Majuscules, Minuscules, Title Case, Sentence case, camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, dot.case, aLtErNaTiNg, iNVERSE.

* Widget Elementor « Case Converter » (catégorie Général) avec réglages de contenu et de style.
* Shortcode `[caseconverta]` utilisable partout (Gutenberg, éditeur classique, widget Shortcode d'Elementor).
* Masquage des outils à 3 niveaux : tout le site (Réglages › CaseConverta, prioritaire sur tout le reste), par page (boîte « CaseConverta » dans l'éditeur de la page), par widget/shortcode.
* SEO : HTML sémantique rendu côté serveur (titres Hn configurables, liste des formats avec explications indexables), données structurées JSON-LD `WebApplication`, CSS/JS chargés seulement sur les pages concernées, JS différé (defer). La police Inter est chargée depuis Google Fonts seulement si le thème ne la fournit pas (désactivable avec le filtre `caseconverta_load_inter`).
* Accessibilité : label sur la zone de saisie, boutons nommés, modale avec gestion du focus et touche Échap.
* Traductions incluses : français, allemand, espagnol, italien, néerlandais, russe, hindi, chinois (la langue de chaque site d'un multisite est suivie automatiquement, y compris avec un code court comme « de »).

== Installation ==

1. Extensions › Ajouter › Téléverser une extension › choisir `caseconverta.zip` › Installer › Activer.
2. Réglages › CaseConverta pour choisir les outils actifs sur tout le site.
3. Elementor : glissez le widget « Case Converter ». Ailleurs : `[caseconverta]`.

== Masquer des outils selon la page ==

* Par page : ouvrez la page dans l'éditeur WordPress, boîte « CaseConverta – masquer des outils » (colonne de droite), cochez les outils à cacher. Fonctionne aussi quand le convertisseur vient d'un modèle Elementor Theme Builder.
* Par widget Elementor : onglet Contenu › Outils › « Masquer ces outils » ou « Uniquement les outils sélectionnés ».
* Par shortcode : `[caseconverta hide="alternating,inverse"]` ou `[caseconverta show="uppercase,lowercase,title"]`.

Identifiants : uppercase, lowercase, title, sentence, camel, pascal, snake, kebab, constant, dot, alternating, inverse.

== Attributs du shortcode ==

* `show` / `hide` : listes d'identifiants séparés par des virgules.
* `page_rules="no"` : ignorer les outils masqués dans la boîte de la page.
* `title`, `title_tag` (h1–h6, div, p), `intro`.
* `align` : alignement du titre et de la description (left, center, right).
* `formats_tag` (défaut h2), `card_tag` (défaut h3).
* `header="no"` : masquer l'en-tête « 12 Formats Available ».
* Grille : 1 outil = pleine largeur, 2 outils = 50 / 50 (empilés sur mobile), 3 et plus = 1 à 3 colonnes.
* `placeholder`, `subtitle`.
* `stats`, `preview`, `schema` : yes / no.
* `class` : classe CSS supplémentaire.

== Filtres pour développeurs ==

* `caseconverta_tools` : liste finale des outils affichés.
* `caseconverta_registered_tools` : registre complet des outils.
* `caseconverta_schema` : tableau JSON-LD (retourner un tableau vide pour le désactiver).
* `caseconverta_should_enqueue` : forcer/empêcher le chargement des fichiers.
* `caseconverta_meta_box_post_types` : types de contenu qui reçoivent la boîte par page.
* `caseconverta_load_inter` : retourner `false` pour ne jamais charger Inter depuis Google Fonts.

== Variables CSS surchargeables par le thème ==

`--ccv-ink`, `--ccv-ink-soft`, `--ccv-accent`, `--ccv-line`, `--ccv-frame-bg`, `--ccv-ring-speed` (vitesse de la bordure animée), `--ccv-select-bg`, `--ccv-select-hover`, `--ccv-font`.

== Changelog ==

= 1.6.1 =
* Compteurs accordés : « 1 word / 2 words », « 1 character / 2 characters » (et formes plurielles de chaque langue).
* Mobile : « Live » et compteurs plus compacts, Clear en icône sur petit écran, la barre reste sur une ligne.

= 1.6.0 =
* Nouveau design du champ de saisie : bordure dégradée animée, indicateur « Live », boutons et zone de texte redessinés (police Inter, 19 px), zone redimensionnable verticalement.
* Placeholder animé « machine à écrire » (en pause quand le champ a le focus ou que l'onglet est caché ; statique si les animations sont réduites).
* Dégradés des cartes du plus foncé au plus clair (orange de Sentence case corrigé).
* Réglages Elementor du bouton Select : fond et survol.

= 1.5.1 =
* Allemand : noms des formats revus (GROSSBUCHSTABEN, Satzschreibweise, Kamelhöcker-Schreibweise…).
* Les noms camelCase, PascalCase, snake_case et kebab-case sont désormais traduisibles.

= 1.5.0 =
* Traductions de l'interface publique en allemand, espagnol, italien, néerlandais, russe, hindi et chinois.
* Une langue est reconnue même avec un code court ou régional (« de », « de_AT », « zh_TW »…).
* Les mots en hindi (signes combinants) ne sont plus coupés par les formats camelCase, snake_case, etc.

= 1.4.0 =
* Suppression du message « Start typing to convert your text » et de son icône.
* Title Case conserve la ponctuation, les espaces et les retours à la ligne.
* Sentence case met la majuscule même après un guillemet ou une parenthèse, et reconnaît une fin de phrase suivie d'un guillemet.
* camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE et dot.case séparent correctement les mots écrits avec tirets, underscores, points ou en camelCase (« my-variable-name » → « myVariableName », « myVariableName » → « my_variable_name »).
* Les outils désactivés dans les réglages ne s'affichent plus nulle part (même en mode « Uniquement les outils sélectionnés »).
* Les règles par page ne sont plus perdues quand un outil est désactivé puis réactivé globalement.
* Sur les archives, les règles par page et l'URL du JSON-LD ne viennent plus d'un article de la liste.
* Boutons Clear / Select / Paste / « View full text » protégés contre les tailles de bouton du thème.
* Le bouton « Select » sélectionne aussi le texte sur iPhone.

= 1.3.0 =
* Bouton de copie plus compact, largeur adaptée au texte, protégé contre les styles de bouton du thème.
* Un seul outil : plus de message « Start typing… », et les deux zones s'agrandissent automatiquement avec le texte.
* Défilement de la zone de saisie et de la popup « View full text » compatible avec les scripts de smooth scroll (Lenis, Locomotive…).
* Barres de défilement violettes toujours visibles (Chrome, Edge, Safari, Firefox).

= 1.2.0 =
* Bouton de copie plus visible, avec le texte « Copy » qui devient « Copied ».
* Bordure blanche autour des icônes des formats.
* Zone de saisie moins haute (120 px par défaut, réglable dans Elementor).
* Un seul outil : la zone de résultat a la même hauteur et la même taille de texte que la zone de saisie.
* Nouveau réglage Elementor « Taille du texte ».

= 1.1.0 =
* Grille : 1 outil en pleine largeur, 2 outils en 50 / 50.
* Le titre (H1 compris) ne déborde plus du widget sur mobile.
* Style : alignement, couleur, typographie et espacement du titre et de la description.
* Option pour masquer l'en-tête des formats.

= 1.0.0 =
* Première version.
