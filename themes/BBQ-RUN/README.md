# Base commune BBQ RUN

BBQ RUN est un thème classique enfant d’Astra (`Template: astra`). L’export SQL local indique `template=astra` et `stylesheet=BBQ-RUN` ; l’état actuel de la base doit être confirmé sur le site en fonctionnement. Les métadonnées WordPress sont dans `style.css` à la racine. L’ancien `assets/css/style.css`, qui ne contient que ces métadonnées, est conservé pour compatibilité et n’est pas chargé.

## Sources et chargement

Le thème utilise du CSS natif : aucune compilation, aucun Sass/Less ni `theme.json`. Les polices Montserrat et Roboto sont locales et déclarées une fois dans `assets/css/bbqrun.css`.

- `assets/css/bbqrun.css` : variables, styles de base, titres communs, conteneurs WooCommerce et tous les CTA.
- `assets/css/header.css`, `footer.css`, `hero.css` : particularités de ces modules.
- `assets/css/front-page.css`, `shop.css`, `product.css`, `cart.css` : particularités des pages, sans styles CTA.
- `functions.php`, `inc/*.php` et `front-page.php` : chargement par `wp_enqueue_style`, dépendances et versionnement du cache. Les couleurs viennent du CSS ; seul le choix dynamique des polices Astra est injecté dans la feuille globale.

Réutiliser les variables existantes : couleurs `--color-blanc`, `--color-noir`, `--color-or-500` (#EB9933), `--color-or-700` (#8C6633), familles/tailles typographiques, échelle `--space-*`, rayons `--radius-*`, transition `--transition-button` et dimensions `--content-*`. Les nuances proches précédemment dispersées sont harmonisées avec la charte demandée. Le texte des CTA est blanc par défaut ; les flèches sont orange au repos et blanches au survol, au focus clavier et à l’activation. Le CTA du hero a une flèche noire au repos, qui devient blanche dans ces états interactifs. Les CTA désactivés ne changent pas de couleur. Le hero et « Notre histoire » réutilisent `.bbq-cta--primary` et `.bbq-cta__icon`, avec le même gabarit. La marge au-dessus de « Notre histoire » reste propre à son conteneur.

Le point de rupture commun mobile est 767px. Les limites propres aux composants (600px pour la newsletter, 48rem pour le hero, etc.) restent dans leurs règles. En CSS natif, les variables `var()` ne fonctionnent pas dans les conditions `@media` : réutiliser les seuils existants plutôt que créer une variable sans effet. Aucune ombre partagée n’a été identifiée ; l’ombre particulière d’un composant reste locale.

## CTA et variantes

Le socle `.bbq-cta` définit les propriétés communes, dont le libellé blanc et le fond noir. La newsletter réutilise le même CTA primaire : fond noir, texte blanc et flèche orange. Les variantes réutilisées sont :

| Classe | Usage |
| --- | --- |
| `bbq-cta` | Socle d’un lien ou bouton d’action |
| `bbq-cta--primary` | Gabarit commun du hero, de « Notre histoire » et de la newsletter |
| `bbq-cta--with-icon` | Icône orange commune aux CTA avec flèche |
| `bbq-cta--hero` | CTA du hero : fond orange, texte noir et flèche noire au repos |
| `bbq-cta--compact` | Action compacte, utilisée pour les filtres, cartes produit et contact boutique |

```html
<a class="bbq-cta bbq-cta--compact" href="/contact/">Nous contacter</a>
<button class="bbq-cta bbq-cta--compact" type="submit">Appliquer</button>
```

Les classes existantes (`gammes-braai__cta`, `selection-produits__card-cta`, `selection-produits__all-cta`, `contact-braai__cta`, `bbq-product__cta`, `bbq-cart__cta`, etc.) conservent leurs tailles, placement et adaptations mobiles dans `bbqrun.css`. Le hero et la section Histoire partagent le gabarit `.bbq-cta--primary` et l’icône `.bbq-cta__icon` ; la variante du hero affiche la flèche noire au repos. Les boutons WooCommerce et newsletter sont reliés au même socle par leurs sélecteurs existants. Les anciens sélecteurs restent des alias pour préserver les usages éventuellement stockés dans les contenus WordPress.

Conserver un lien pour naviguer, un bouton pour une action et un focus clavier visible. Les états survol, focus, actif et désactivé sont regroupés avec le composant ; les exceptions de contraste et de mise en page restent explicites. `aria-disabled` décrit un état mais ne bloque pas une navigation : utiliser l’attribut natif `disabled` pour les boutons concernés et gérer le comportement d’un lien désactivé si ce besoin apparaît.

## Autres composants partagés

Les trois vues WooCommerce partagent leurs conteneurs Astra, largeurs de contenu et ajustement mobile dans `bbqrun.css`. Leurs particularités restent dans leur feuille de page. La carte produit unique se trouve dans `template-parts/product-card.php`. L’accueil lui transmet ses quatre produits éditoriaux ; `template-parts/shop/product-card.php` adapte les produits WooCommerce pour la boutique et les suggestions de la fiche produit. Sa structure et ses styles résident dans un seul composant CSS global ; les grilles déterminent uniquement le nombre de colonnes.

`assets/js/quantity.js` partage les contrôles de quantité produit/panier : minimum, maximum, pas, champs désactivés et événements `input`/`change`. Le minimum par défaut reste 0 pour le panier et 1 pour un produit. `assets/js/cart.js` ne contient que la synchronisation propre au formulaire de code promo. L’ancien fichier `product.js` a été remplacé ; son handle WordPress `bbq-run-product` reste un alias de dépendances, sans téléchargement supplémentaire.

## Maintenance

Avant de créer un style ou un composant, rechercher et réutiliser l’existant. Centraliser les propriétés communes et ne créer une variante que pour un besoin distinct.

Chercher d’abord les classes et template parts existants. Ajouter une variante seulement pour une différence réelle et utilisée ; garder le placement particulier dans la classe existante. Ne pas recopier le socle CTA dans une feuille de page. Ne pas supprimer une ancienne classe sans contrôler aussi les contenus, blocs et réglages enregistrés en base.

## Commandes et contrôles

Depuis `wp-content`, aucune étape de compilation n’est nécessaire :

```sh
php -l themes/BBQ-RUN/functions.php
php -l themes/BBQ-RUN/inc/product.php
php -l themes/BBQ-RUN/inc/cart.php
php themes/BBQ-RUN/tests/pricing.php
node --check themes/BBQ-RUN/assets/js/quantity.js
node --check themes/BBQ-RUN/assets/js/cart.js
git diff --check
git diff -- themes/BBQ-RUN
```

Contrôles exécutés : syntaxe de tous les PHP et JavaScript du thème, structure des blocs CSS, absence de CTA dans les autres CSS, variantes effectivement utilisées, définition unique des nouveaux tokens et absence de doublons des conteneurs regroupés. Des contrôles isolés ont aussi vérifié 11 cas de quantité et les dépendances/URL de chargement des styles et scripts pour les vues boutique, produit et panier. Ces contrôles isolés ne remplacent pas une exécution WordPress réelle.

Le serveur local n’a répondu ni à `bbq-run.local` ni à l’URL `localhost:10102` enregistrée dans l’export SQL. Restent à vérifier sur une instance active : rendu ordinateur/mobile, ordre final des styles tiers, survol/focus/actif/désactivation, formulaires, navigation et contenus enregistrés en base. Les alias de compatibilité sont conservés en attendant cette vérification.

Les ajustements des détourages Hexagon et 800 Super Deluxe sont définis dans le composant commun et appliqués par nom de modèle sur toutes les pages. Les anciens sélecteurs de cartes sont conservés comme alias dans la feuille globale en attendant la vérification des éventuels contenus enregistrés en base. Les descriptions courtes restent sur les fiches produit. Les cartes utilisent `inc/pricing.php` pour afficher les prix WooCommerce : prix natif si les variations ont le même prix, « À partir de » avec le minimum selon le réglage de taxes lorsque leurs prix diffèrent, et « Prix sur demande » en l’absence de prix. Un prix nul reste un prix valide. Les suffixes fiscaux proviennent de la variation sélectionnée, avec son prix brut et sa classe de taxe. À l’accueil, le prix n’est affiché que pour une carte déjà associée à une fiche produit publiée ; les modèles sans correspondance ne reçoivent aucun prix inventé.

Les propositions éditoriales et les points commerciaux à faire valider sont regroupés dans `AUDIT-UX-UI.md`. Ils ne modifient pas les textes publiés ni les données produits.
